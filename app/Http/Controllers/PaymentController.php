<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Plan;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function pricing(): View
    {
        $plans = Plan::active()->get();
        return view('pricing', compact('plans'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_period' => ['required', 'in:monthly,yearly,lifetime'],
            'gateway' => ['required', 'in:stripe,paypal'],
            'coupon_code' => ['nullable', 'string'],
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $user = $request->user();

        if ($validated['gateway'] === 'stripe') {
            $url = $this->paymentService->createStripeCheckout(
                $user,
                $plan,
                $validated['billing_period'],
                $validated['coupon_code'] ?? null
            );
            return redirect()->away($url);
        }

        // PayPal
        $response = $this->paymentService->createPayPalOrder(
            $user,
            $plan,
            $validated['billing_period'],
            $validated['coupon_code'] ?? null
        );

        $approvalUrl = collect($response['links'] ?? [])
            ->firstWhere('rel', 'approve')['href'] ?? null;

        if ($approvalUrl) {
            return redirect()->away($approvalUrl);
        }

        return back()->with('error', 'Failed to create PayPal order. Please try again.');
    }

    public function success(Request $request): View
    {
        return view('payment.success');
    }

    public function cancel(): View
    {
        return view('payment.cancel');
    }

    public function paypalSuccess(Request $request): RedirectResponse
    {
        $orderId = $request->query('token');

        if (!$orderId) {
            return redirect()->route('pricing')->with('error', 'Invalid PayPal response.');
        }

        try {
            $this->paymentService->capturePayPalOrder($orderId);
            return redirect()->route('payment.success');
        } catch (\Exception $e) {
            return redirect()->route('pricing')->with('error', 'Payment capture failed: ' . $e->getMessage());
        }
    }

    public function stripeWebhook(Request $request): JsonResponse
    {
        try {
            $this->paymentService->handleStripeWebhook(
                $request->getContent(),
                $request->header('Stripe-Signature', '')
            );
            return response()->json(['received' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function validateCoupon(Request $request): JsonResponse
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Invalid or expired coupon code.']);
        }

        return response()->json([
            'valid' => true,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'message' => $coupon->type === 'percentage'
                ? "{$coupon->value}% discount applied!"
                : "\${$coupon->value} discount applied!",
        ]);
    }

    public function history(Request $request): View
    {
        $payments = $request->user()->payments()->with('plan')->latest()->paginate(20);
        return view('payment.history', compact('payments'));
    }
}
