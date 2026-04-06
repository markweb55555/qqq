<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'user',
            'plan' => 'free',
            'videos_used_this_month' => 0,
            'usage_reset_at' => now(),
            'preferred_language' => 'en',
            'theme' => 'light',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => ['role' => 'admin', 'plan' => 'lifetime']);
    }

    public function pro(): static
    {
        return $this->state(fn (array $attributes) => ['plan' => 'pro', 'plan_expires_at' => now()->addMonth()]);
    }
}
