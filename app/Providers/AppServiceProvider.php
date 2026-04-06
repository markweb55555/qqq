<?php

namespace App\Providers;

use App\Services\AI\AIServiceInterface;
use App\Services\AI\GeminiService;
use App\Services\AI\OpenAIService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AIServiceInterface::class, function ($app) {
            $provider = config('visionsop.ai_provider', 'openai');

            return match ($provider) {
                'gemini' => new GeminiService(),
                default => new OpenAIService(),
            };
        });
    }

    public function boot(): void
    {
        //
    }
}
