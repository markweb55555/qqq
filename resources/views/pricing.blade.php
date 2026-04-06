@extends('layouts.app')
@section('title', 'Pricing')

@section('content')
<div class="text-center mb-12">
    <h1 class="text-3xl font-bold">Choose Your Plan</h1>
    <p class="text-gray-600 dark:text-gray-400 mt-2">Start free, upgrade when you need more</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
    @foreach($plans as $plan)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm {{ $plan->slug === 'pro' ? 'ring-2 ring-primary-500 relative' : '' }} p-6">
        @if($plan->slug === 'pro')
        <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary-600 text-white text-xs font-bold px-3 py-1 rounded-full">Most Popular</span>
        @endif
        <h3 class="text-xl font-bold">{{ $plan->name }}</h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">{{ $plan->description }}</p>
        <div class="mt-4">
            <span class="text-4xl font-extrabold">${{ number_format($plan->price_monthly, 0) }}</span>
            <span class="text-gray-500">/mo</span>
        </div>
        @if($plan->price_yearly > 0)
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">${{ number_format($plan->price_yearly, 0) }}/year (save {{ round((1 - $plan->price_yearly / ($plan->price_monthly * 12)) * 100) }}%)</p>
        @endif
        <ul class="mt-6 space-y-3">
            <li class="flex items-center text-sm"><svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $plan->max_videos_per_month === -1 ? 'Unlimited' : $plan->max_videos_per_month }} videos/month</li>
            <li class="flex items-center text-sm"><svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>{{ $plan->max_video_duration_minutes }} min max duration</li>
            <li class="flex items-center text-sm"><svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Export: {{ implode(', ', array_map('strtoupper', $plan->export_formats ?? [])) }}</li>
            <li class="flex items-center text-sm">
                <svg class="w-4 h-4 {{ $plan->watermark ? 'text-red-500' : 'text-green-500' }} mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="{{ $plan->watermark ? 'M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z' : 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' }}" clip-rule="evenodd"/></svg>
                {{ $plan->watermark ? 'Watermark on exports' : 'No watermark' }}
            </li>
            @if($plan->priority_processing)<li class="flex items-center text-sm"><svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Priority processing</li>@endif
        </ul>
        @auth
            @if(auth()->user()->plan === $plan->slug)
            <button disabled class="mt-6 w-full py-2.5 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-500 font-medium cursor-not-allowed">Current Plan</button>
            @elseif(!$plan->isFree())
            <form method="POST" action="{{ route('payment.checkout') }}" class="mt-6">
                @csrf
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <input type="hidden" name="billing_period" value="monthly">
                <input type="hidden" name="gateway" value="stripe">
                <button type="submit" class="w-full py-2.5 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Upgrade Now</button>
            </form>
            @endif
        @else
        <a href="{{ route('register') }}" class="mt-6 block w-full py-2.5 rounded-lg text-center {{ $plan->isFree() ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-200' : 'text-white bg-primary-600 hover:bg-primary-700' }} font-medium">Get Started</a>
        @endauth
    </div>
    @endforeach
</div>
@endsection
