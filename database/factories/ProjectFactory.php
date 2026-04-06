<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'language' => 'en',
            'status' => 'draft',
            'video_path' => 'videos/test/sample.mp4',
            'video_original_name' => 'sample.mp4',
            'video_size' => fake()->numberBetween(1000000, 50000000),
            'video_duration' => fake()->randomFloat(1, 10, 300),
            'frame_count' => 0,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $a) => ['status' => 'completed', 'processed_at' => now()]);
    }

    public function processing(): static
    {
        return $this->state(fn (array $a) => ['status' => 'processing']);
    }
}
