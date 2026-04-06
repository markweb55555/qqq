<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@visionsop.ai',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'plan' => 'lifetime',
            'email_verified_at' => now(),
            'usage_reset_at' => now(),
        ]);

        // Create demo user
        User::create([
            'name' => 'Demo User',
            'email' => 'demo@visionsop.ai',
            'password' => Hash::make('password'),
            'role' => 'user',
            'plan' => 'free',
            'email_verified_at' => now(),
            'usage_reset_at' => now(),
        ]);

        // Create plans
        Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Get started with basic SOP generation',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'price_lifetime' => 0,
            'max_videos_per_month' => 3,
            'max_video_duration_minutes' => 5,
            'export_formats' => ['markdown'],
            'watermark' => true,
            'priority_processing' => false,
            'custom_branding' => false,
            'api_access' => false,
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Plan::create([
            'name' => 'Pro',
            'slug' => 'pro',
            'description' => 'For professionals who need more power',
            'price_monthly' => 19.99,
            'price_yearly' => 199.99,
            'price_lifetime' => 499.99,
            'max_videos_per_month' => 50,
            'max_video_duration_minutes' => 60,
            'export_formats' => ['pdf', 'markdown', 'html'],
            'watermark' => false,
            'priority_processing' => true,
            'custom_branding' => false,
            'api_access' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Plan::create([
            'name' => 'Lifetime',
            'slug' => 'lifetime',
            'description' => 'One-time payment, unlimited access forever',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'price_lifetime' => 799.99,
            'max_videos_per_month' => -1,
            'max_video_duration_minutes' => 120,
            'export_formats' => ['pdf', 'markdown', 'html'],
            'watermark' => false,
            'priority_processing' => true,
            'custom_branding' => true,
            'api_access' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }
}
