<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService implements AIServiceInterface
{
    private string $apiKey;
    private string $model;
    private int $maxTokens;

    public function __construct()
    {
        $this->apiKey = config('visionsop.gemini.api_key');
        $this->model = config('visionsop.gemini.model', 'gemini-1.5-pro');
        $this->maxTokens = config('visionsop.gemini.max_tokens', 4096);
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

        $parts = [
            ['text' => $systemPrompt . "\n\n" . $userPrompt],
        ];

        // Add images as inline data
        foreach ($framePaths as $framePath) {
            $fullPath = storage_path('app/public/' . $framePath);
            if (!file_exists($fullPath)) {
                continue;
            }

            $imageData = base64_encode(file_get_contents($fullPath));
            $mimeType = mime_content_type($fullPath) ?: 'image/png';

            $parts[] = [
                'inline_data' => [
                    'mime_type' => $mimeType,
                    'data' => $imageData,
                ],
            ];
        }

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

            $response = Http::timeout(120)->post($url, [
                'contents' => [
                    ['parts' => $parts],
                ],
                'generationConfig' => [
                    'maxOutputTokens' => $this->maxTokens,
                    'temperature' => 0.3,
                ],
            ]);

            if (!$response->successful()) {
                Log::error('Gemini API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new RuntimeException('Gemini API request failed: ' . $response->body());
            }

            $result = $response->json();
            $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Extract JSON from response
            $text = trim($text);
            if (str_starts_with($text, '```')) {
                $text = preg_replace('/^```(?:json)?\s*/', '', $text);
                $text = preg_replace('/\s*```$/', '', $text);
            }

            $steps = json_decode($text, true);

            if (!is_array($steps)) {
                Log::error('Failed to parse Gemini response as JSON', ['response' => $text]);
                throw new RuntimeException('Failed to parse AI response as structured steps');
            }

            return $steps;
        } catch (RuntimeException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Gemini service error', ['error' => $e->getMessage()]);
            throw new RuntimeException('AI analysis failed: ' . $e->getMessage());
        }
    }

    public function translateText(string $text, string $targetLanguage): string
    {
        $languageName = config("visionsop.languages.{$targetLanguage}", $targetLanguage);

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

            $response = Http::timeout(60)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "Translate the following text to {$languageName}. Maintain the original formatting and structure. Only return the translated text.\n\n{$text}"],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'maxOutputTokens' => $this->maxTokens,
                    'temperature' => 0.2,
                ],
            ]);

            if (!$response->successful()) {
                throw new RuntimeException('Translation failed');
            }

            return $response->json('candidates.0.content.parts.0.text', $text);
        } catch (\Exception $e) {
            Log::error('Gemini translation error', ['error' => $e->getMessage()]);
            return $text;
        }
    }

    public function getProviderName(): string
    {
        return 'Google Gemini (' . $this->model . ')';
    }
}
