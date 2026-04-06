@extends('layouts.app')
@section('title', 'Payment Successful')

@section('content')
<div class="max-w-lg mx-auto text-center py-16">
    <div class="w-20 h-20 mx-auto mb-6 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="text-2xl font-bold mb-2">Payment Successful!</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-6">Your plan has been upgraded. You can now enjoy all premium features.</p>
    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Go to Dashboard</a>
</div>
@endsection
