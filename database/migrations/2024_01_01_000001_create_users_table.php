<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->string('plan', 20)->default('free'); // free, pro, lifetime
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();
            $table->string('paypal_subscription_id')->nullable();
            $table->timestamp('plan_expires_at')->nullable();
            $table->integer('videos_used_this_month')->default(0);
            $table->timestamp('usage_reset_at')->nullable();
            $table->string('preferred_language', 5)->default('en');
            $table->string('theme', 10)->default('light'); // light, dark
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['plan', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
