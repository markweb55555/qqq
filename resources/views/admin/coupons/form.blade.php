@extends('layouts.admin')
@section('title', 'Create Coupon')

@section('content')
<form method="POST" action="{{ route('admin.coupons.store') }}" class="max-w-lg bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-4">
    @csrf
    <div><label class="block text-sm font-medium mb-1">Coupon Code</label><input type="text" name="code" value="{{ old('code') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5 font-mono uppercase" placeholder="SAVE20"></div>
    <div class="grid grid-cols-2 gap-4">
        <div><label class="block text-sm font-medium mb-1">Type</label><select name="type" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"><option value="percentage">Percentage</option><option value="fixed">Fixed Amount</option></select></div>
        <div><label class="block text-sm font-medium mb-1">Value</label><input type="number" step="0.01" name="value" value="{{ old('value') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    </div>
    <div><label class="block text-sm font-medium mb-1">Max Uses (blank = unlimited)</label><input type="number" name="max_uses" value="{{ old('max_uses') }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    <div><label class="block text-sm font-medium mb-1">Expires At (optional)</label><input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></div>
    <label class="flex items-center"><input type="checkbox" name="is_active" value="1" checked class="rounded mr-2"> Active</label>
    <div class="flex space-x-2"><button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg font-medium">Create Coupon</button><a href="{{ route('admin.coupons') }}" class="px-4 py-2.5 bg-gray-100 dark:bg-gray-700 rounded-lg font-medium">Cancel</a></div>
</form>
@endsection
