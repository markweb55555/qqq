@extends('layouts.admin')
@section('title', 'System Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
    @csrf @method('PUT')

    {{-- AI Provider --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="font-semibold mb-4">AI Configuration</h3>
        <div class="space-y-4">
            <div><label class="block text-sm font-medium mb-1">AI Provider</label>
                <select name="ai_provider" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                    <option value="openai" {{ $settings['ai_provider'] === 'openai' ? 'selected' : '' }}>OpenAI (GPT-4o)</option>
                    <option value="gemini" {{ $settings['ai_provider'] === 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                </select></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1">OpenAI API Key</label><input type="password" name="openai_api_key" value="{{ $settings['openai_api_key'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
                <div><label class="block text-sm font-medium mb-1">OpenAI Model</label><input type="text" name="openai_model" value="{{ $settings['openai_model'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1">Gemini API Key</label><input type="password" name="gemini_api_key" value="{{ $settings['gemini_api_key'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
                <div><label class="block text-sm font-medium mb-1">Gemini Model</label><input type="text" name="gemini_model" value="{{ $settings['gemini_model'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
            </div>
            <div><label class="block text-sm font-medium mb-1">AI System Prompt</label><textarea name="ai_system_prompt" rows="4" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">{{ $settings['ai_system_prompt'] }}</textarea></div>
        </div>
    </div>

    {{-- Video Processing --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="font-semibold mb-4">Video Processing</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium mb-1">Frame Extraction Interval (seconds)</label><input type="number" name="frame_interval" value="{{ $settings['frame_interval'] }}" min="1" max="30" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
            <div><label class="block text-sm font-medium mb-1">Max Video Size (MB)</label><input type="number" name="max_video_size_mb" value="{{ $settings['max_video_size_mb'] }}" min="10" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        </div>
    </div>

    {{-- Watermark --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="font-semibold mb-4">Watermark</h3>
        <div class="space-y-4">
            <label class="flex items-center"><input type="checkbox" name="watermark_enabled" value="1" {{ $settings['watermark_enabled'] ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 mr-2"> Enable watermark on free plan exports</label>
            <div><label class="block text-sm font-medium mb-1">Watermark Text</label><input type="text" name="watermark_text" value="{{ $settings['watermark_text'] }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
        </div>
    </div>

    <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700">Save Settings</button>
</form>
@endsection
