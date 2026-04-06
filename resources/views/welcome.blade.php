@extends('layouts.app')
@section('title', 'Transform Videos into Professional SOPs')

@section('content')
<div class="text-center py-16 md:py-24">
    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">
        Transform Videos into<br>
        <span class="text-primary-600">Professional SOPs</span>
    </h1>
    <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600 dark:text-gray-400">
        Upload a screen recording and let AI automatically generate step-by-step Standard Operating Procedures with screenshots and detailed instructions.
    </p>
    <div class="mt-10 flex justify-center space-x-4">
        <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 rounded-lg text-base font-medium text-white bg-primary-600 hover:bg-primary-700 shadow-lg">
            Start Free Trial
        </a>
        <a href="{{ route('pricing') }}" class="inline-flex items-center px-8 py-3 rounded-lg text-base font-medium text-primary-700 bg-primary-100 hover:bg-primary-200 dark:bg-primary-900 dark:text-primary-300">
            View Pricing
        </a>
    </div>
</div>

{{-- How it Works --}}
<div class="py-16" id="how-it-works">
    <h2 class="text-3xl font-bold text-center mb-12">How It Works</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">1. Upload Video</h3>
            <p class="text-gray-600 dark:text-gray-400">Upload your screen recording showing a process or workflow you want to document.</p>
        </div>
        <div class="text-center p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">2. AI Processes</h3>
            <p class="text-gray-600 dark:text-gray-400">Our AI extracts key frames, analyzes each step, and generates clear written instructions.</p>
        </div>
        <div class="text-center p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h3 class="text-lg font-semibold mb-2">3. Export SOP</h3>
            <p class="text-gray-600 dark:text-gray-400">Review, edit, and export your professional SOP as PDF, Markdown, or HTML.</p>
        </div>
    </div>
</div>

{{-- Features --}}
<div class="py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Powerful Features</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
            ['title' => 'AI-Powered Analysis', 'desc' => 'GPT-4o and Gemini 1.5 Pro support for accurate step detection', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['title' => 'Multi-Language', 'desc' => 'Auto-translate your SOPs into 12+ languages instantly', 'icon' => 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129'],
            ['title' => 'Professional Exports', 'desc' => 'Export to beautifully designed PDF, Markdown, or HTML', 'icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
            ['title' => 'Drag & Drop Editor', 'desc' => 'Reorder, edit, add, or remove steps with an intuitive editor', 'icon' => 'M4 6h16M4 12h16M4 18h7'],
            ['title' => 'Dark Mode', 'desc' => 'Beautiful dark and light themes for comfortable viewing', 'icon' => 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z'],
            ['title' => 'Team Ready', 'desc' => 'Subscription plans with usage limits and payment gateways', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ] as $feature)
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <svg class="w-8 h-8 text-primary-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"/></svg>
            <h3 class="text-lg font-semibold mb-1">{{ $feature['title'] }}</h3>
            <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $feature['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection
