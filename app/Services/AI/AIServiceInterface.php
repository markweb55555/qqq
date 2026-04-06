<?php

namespace App\Services\AI;

interface AIServiceInterface
{
    /**
     * Analyze frames/screenshots and generate SOP steps.
     *
     * @param array $framePaths Array of file paths to frame images
     * @param string $language Target language for the output
     * @param string|null $customPrompt Optional custom prompt override
     * @return array Array of structured SOP steps
     */
    public function analyzeFrames(array $framePaths, string $language = 'en', ?string $customPrompt = null): array;

    /**
     * Translate text to a target language.
     *
     * @param string $text Text to translate
     * @param string $targetLanguage Target language code
     * @return string Translated text
     */
    public function translateText(string $text, string $targetLanguage): string;

    /**
     * Get the name of the current AI provider.
     */
    public function getProviderName(): string;
}
