@extends('layouts.admin')
@section('title', 'Plans')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold">Subscription Plans</h2>
    <a href="{{ route('admin.plans.create') }}" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-medium">+ New Plan</a>
</div>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monthly</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Yearly</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Videos/mo</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($plans as $plan)
            <tr>
                <td class="px-6 py-4 font-medium text-sm">{{ $plan->name }}</td>
                <td class="px-6 py-4 text-sm">${{ number_format($plan->price_monthly, 2) }}</td>
                <td class="px-6 py-4 text-sm">${{ number_format($plan->price_yearly, 2) }}</td>
                <td class="px-6 py-4 text-sm">{{ $plan->max_videos_per_month === -1 ? 'Unlimited' : $plan->max_videos_per_month }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full {{ $plan->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td class="px-6 py-4"><a href="{{ route('admin.plans.edit', $plan) }}" class="text-sm text-primary-600 hover:underline">Edit</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
