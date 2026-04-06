<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OpenAIService implements AIServiceInterface
{
    private string $apiKey;
    private string $model;
    private int $maxTokens;

    public function __construct()
    {
        $this->apiKey = config('visionsop.openai.api_key');
        $this->model = config('visionsop.openai.model', 'gpt-4o');
        $this->maxTokens = config('visionsop.openai.max_tokens', 4096);
    }

    public function analyzeFrames(array $framePaths, string $language = 'en', ?string $customPrompt = null): array
    {
        $systemPrompt = $customPrompt ?? config('visionsop.ai_system_prompt');
        $languageName = config("visionsop.languages.{$language}", 'English');

        $userPrompt = <<<PROMPT
Analyze these sequential screenshots from a screen recording and create a detailed Standard Operating Procedure (SOP).

For each distinct step visible in the screenshots, provide:
1. A clear, concise step title
2. A detailed description of what action to take
3. Any important notes or warnings

Output the response in {$languageName} language.

Return your response as a valid JSON array with this exact structure:
[
  {
    "step_number": 1,
    "title": "Step title here",
    "description": "Detailed step description here",
    "notes": "Optional notes or warnings"
  }
]

Important:
- Combine similar/redundant screenshots into single steps
- Be specific about UI elements (buttons, menus, fields) to click or interact with
- Include keyboard shortcuts if applicable
- Number steps sequentially
- Only return the JSON array, no other text
PROMPT;

        $content = [
            ['type' => 'text', 'text' => $userPrompt],
        ];

        // Add images as base64-encoded content
        foreach ($framePaths as $framePath) {
            $fullPath = storage_path('app/public/' . $framePath);
            if (!file_exists($fullPath)) {
                continue;
            }

            $imageData = base64_encode(file_get_contents($fullPath));
            $mimeType = mime_content_type($fullPath) ?: 'image/png';

            $content[] = [
                'type' => 'image_url',
                'image_url' => [
                    'url' => "data:{$mimeType};base64,{$imageData}",
                    'detail' => 'high',
                ],
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'max_tokens' => $this->maxTokens,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $content],
                ],
            ]);

            if (!$response->successful()) {
                Log::error('OpenAI API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new RuntimeException('OpenAI API request failed: ' . $response->body());
            }

            $result = $response->json();
            $text = $result['choices'][0]['message']['content'] ?? '';

            // Extract JSON from the response (handle markdown code blocks)
            $text = trim($text);
            if (str_starts_with($text, '```')) {
                $text = preg_replace('/^```(?:json)?\s*/', '', $text);
                $text = preg_replace('/\s*```$/', '', $text);
            }

            $steps = json_decode($text, true);

            if (!is_array($steps)) {
                Log::error('Failed to parse OpenAI response as JSON', ['response' => $text]);
                throw new RuntimeException('Failed to parse AI response as structured steps');
            }

            return $steps;
        } catch (RuntimeException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('OpenAI service error', ['error' => $e->getMessage()]);
            throw new RuntimeException('AI analysis failed: ' . $e->getMessage());
        }
    }

    public function translateText(string $text, string $targetLanguage): string
    {
        $languageName = config("visionsop.languages.{$targetLanguage}", $targetLanguage);

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model,
                'max_tokens' => $this->maxTokens,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a professional translator. Translate the following text to {$languageName}. Maintain the original formatting and structure. Only return the translated text.",
                    ],
                    ['role' => 'user', 'content' => $text],
                ],
            ]);

            if (!$response->successful()) {
                throw new RuntimeException('Translation failed');
            }

            return $response->json('choices.0.message.content', $text);
        } catch (\Exception $e) {
            Log::error('Translation error', ['error' => $e->getMessage()]);
            return $text; // Return original text on failure
        }
    }

    public function getProviderName(): string
    {
        return 'OpenAI (' . $this->model . ')';
    }
}
