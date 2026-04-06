<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Free, Pro, Lifetime
            $table->string('slug')->unique(); // free, pro, lifetime
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 10, 2)->default(0);
            $table->decimal('price_yearly', 10, 2)->default(0);
            $table->decimal('price_lifetime', 10, 2)->default(0);
            $table->integer('max_videos_per_month')->default(3); // -1 for unlimited
            $table->integer('max_video_duration_minutes')->default(5);
            $table->json('export_formats'); // ['pdf', 'markdown', 'html']
            $table->boolean('watermark')->default(true);
            $table->boolean('priority_processing')->default(false);
            $table->boolean('custom_branding')->default(false);
            $table->boolean('api_access')->default(false);
            $table->string('stripe_price_monthly_id')->nullable();
            $table->string('stripe_price_yearly_id')->nullable();
            $table->string('paypal_plan_monthly_id')->nullable();
            $table->string('paypal_plan_yearly_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
