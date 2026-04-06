@extends('layouts.app')
@section('title', 'Payment Cancelled')

@section('content')
<div class="max-w-lg mx-auto text-center py-16">
    <div class="w-20 h-20 mx-auto mb-6 bg-yellow-100 dark:bg-yellow-900 rounded-full flex items-center justify-center">
        <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
    </div>
    <h1 class="text-2xl font-bold mb-2">Payment Cancelled</h1>
    <p class="text-gray-600 dark:text-gray-400 mb-6">Your payment was not completed. You can try again anytime.</p>
    <a href="{{ route('pricing') }}" class="inline-flex items-center px-6 py-3 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Back to Pricing</a>
</div>
@endsection
