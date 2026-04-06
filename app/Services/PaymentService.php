<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;
use Stripe\Webhook as StripeWebhook;

class PaymentService
{
    /**
     * Create a Stripe Checkout session for a plan.
     */
    public function createStripeCheckout(User $user, Plan $plan, string $billingPeriod, ?string $couponCode = null): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $priceId = $billingPeriod === 'yearly'
            ? $plan->stripe_price_yearly_id
            : $plan->stripe_price_monthly_id;

        if (!$priceId && $billingPeriod === 'lifetime') {
            // For lifetime, create a one-time payment
            $amount = (int) ($plan->price_lifetime * 100);

            if ($couponCode) {
                $coupon = Coupon::where('code', $couponCode)->first();
                if ($coupon && $coupon->isValid()) {
                    $discount = $coupon->calculateDiscount($plan->price_lifetime);
                    $amount = (int) (($plan->price_lifetime - $discount) * 100);
                }
            }

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => "VisionSOP AI - {$plan->name} (Lifetime)",
                            'description' => $plan->description,
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel'),
                'client_reference_id' => $user->id,
                'metadata' => [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'billing_period' => 'lifetime',
                    'coupon_code' => $couponCode,
                ],
            ]);

            return $session->url;
        }

        $params = [
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price' => $priceId,
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.cancel'),
            'client_reference_id' => $user->id,
            'metadata' => [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'billing_period' => $billingPeriod,
                'coupon_code' => $couponCode,
            ],
        ];

        if ($user->stripe_customer_id) {
            $params['customer'] = $user->stripe_customer_id;
        } else {
            $params['customer_email'] = $user->email;
        }

        $session = StripeSession::create($params);

        return $session->url;
    }

    /**
     * Handle Stripe webhook events.
     */
    public function handleStripeWebhook(string $payload, string $signature): void
    {
        try {
            $event = StripeWebhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed', ['error' => $e->getMessage()]);
            throw new RuntimeException('Invalid webhook signature');
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handleStripeCheckoutCompleted($event->data->object);
                break;
            case 'customer.subscription.deleted':
                $this->handleStripeSubscriptionCancelled($event->data->object);
                break;
            case 'invoice.payment_failed':
                $this->handleStripePaymentFailed($event->data->object);
                break;
        }
    }

    private function handleStripeCheckoutCompleted($session): void
    {
        $userId = $session->metadata->user_id ?? $session->client_reference_id;
        $planId = $session->metadata->plan_id ?? null;
        $billingPeriod = $session->metadata->billing_period ?? 'monthly';
        $couponCode = $session->metadata->coupon_code ?? null;

        $user = User::find($userId);
        $plan = Plan::find($planId);

        if (!$user || !$plan) {
            Log::error('Stripe webhook: user or plan not found', [
                'user_id' => $userId,
                'plan_id' => $planId,
            ]);
            return;
        }

        // Record payment
        Payment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'gateway' => 'stripe',
            'gateway_payment_id' => $session->payment_intent ?? $session->id,
            'gateway_subscription_id' => $session->subscription ?? null,
            'amount' => ($session->amount_total ?? 0) / 100,
            'currency' => strtoupper($session->currency ?? 'USD'),
            'status' => 'completed',
            'type' => $billingPeriod === 'lifetime' ? 'one_time' : 'subscription',
            'billing_period' => $billingPeriod,
        ]);

        // Update user plan
        $expiresAt = match ($billingPeriod) {
            'yearly' => now()->addYear(),
            'lifetime' => null,
            default => now()->addMonth(),
        };

        $user->update([
            'plan' => $plan->slug,
            'stripe_customer_id' => $session->customer ?? $user->stripe_customer_id,
            'stripe_subscription_id' => $session->subscription ?? $user->stripe_subscription_id,
            'plan_expires_at' => $expiresAt,
        ]);

        // Apply coupon if present
        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            $coupon?->incrementUsage();
        }
    }

    private function handleStripeSubscriptionCancelled($subscription): void
    {
        $user = User::where('stripe_subscription_id', $subscription->id)->first();
        if ($user) {
            $user->update([
                'plan' => 'free',
                'stripe_subscription_id' => null,
                'plan_expires_at' => null,
            ]);
        }
    }

    private function handleStripePaymentFailed($invoice): void
    {
        $customerId = $invoice->customer;
        $user = User::where('stripe_customer_id', $customerId)->first();
        if ($user) {
            Log::warning('Stripe payment failed', ['user_id' => $user->id]);
        }
    }

    /**
     * Create a PayPal order for a plan.
     */
    public function createPayPalOrder(User $user, Plan $plan, string $billingPeriod, ?string $couponCode = null): array
    {
        $amount = match ($billingPeriod) {
            'yearly' => $plan->price_yearly,
            'lifetime' => $plan->price_lifetime,
            default => $plan->price_monthly,
        };

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid()) {
                $amount -= $coupon->calculateDiscount($amount);
            }
        }

        $provider = \PayPal::setProvider();
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        $provider->setAccessToken($token);

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'USD',
                    'value' => number_format($amount, 2, '.', ''),
                ],
                'description' => "VisionSOP AI - {$plan->name} ({$billingPeriod})",
                'custom_id' => json_encode([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'billing_period' => $billingPeriod,
                    'coupon_code' => $couponCode,
                ]),
            ]],
            'application_context' => [
                'return_url' => route('payment.paypal.success'),
                'cancel_url' => route('payment.cancel'),
            ],
        ]);

        return $response;
    }

    /**
     * Capture a PayPal order after approval.
     */
    public function capturePayPalOrder(string $orderId): void
    {
        $provider = \PayPal::setProvider();
        $provider->setApiCredentials(config('paypal'));
        $token = $provider->getAccessToken();
        $provider->setAccessToken($token);

        $response = $provider->capturePaymentOrder($orderId);

        if (!isset($response['status']) || $response['status'] !== 'COMPLETED') {
            throw new RuntimeException('PayPal payment capture failed');
        }

        $customData = json_decode(
            $response['purchase_units'][0]['payments']['captures'][0]['custom_id'] ?? '{}',
            true
        );

        $user = User::find($customData['user_id'] ?? 0);
        $plan = Plan::find($customData['plan_id'] ?? 0);
        $billingPeriod = $customData['billing_period'] ?? 'monthly';

        if (!$user || !$plan) {
            Log::error('PayPal capture: user or plan not found', $customData);
            return;
        }

        $capturedAmount = $response['purchase_units'][0]['payments']['captures'][0]['amount']['value'] ?? 0;

        Payment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'gateway' => 'paypal',
            'gateway_payment_id' => $orderId,
            'amount' => $capturedAmount,
            'currency' => 'USD',
            'status' => 'completed',
            'type' => $billingPeriod === 'lifetime' ? 'one_time' : 'subscription',
            'billing_period' => $billingPeriod,
            'gateway_response' => $response,
        ]);

        $expiresAt = match ($billingPeriod) {
            'yearly' => now()->addYear(),
            'lifetime' => null,
            default => now()->addMonth(),
        };

        $user->update([
            'plan' => $plan->slug,
            'paypal_subscription_id' => $orderId,
            'plan_expires_at' => $expiresAt,
        ]);

        if ($couponCode = $customData['coupon_code'] ?? null) {
            $coupon = Coupon::where('code', $couponCode)->first();
            $coupon?->incrementUsage();
        }
    }
}
