@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
{{-- Stats Grid --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label' => 'Total Users', 'value' => $stats['total_users'], 'color' => 'blue'],
        ['label' => 'Pro Users', 'value' => $stats['pro_users'], 'color' => 'purple'],
        ['label' => 'Total Projects', 'value' => $stats['total_projects'], 'color' => 'green'],
        ['label' => 'Total Revenue', 'value' => '$' . number_format($stats['total_revenue'], 2), 'color' => 'yellow'],
        ['label' => 'Monthly Revenue', 'value' => '$' . number_format($stats['monthly_revenue'], 2), 'color' => 'indigo'],
        ['label' => 'Today Revenue', 'value' => '$' . number_format($stats['today_revenue'], 2), 'color' => 'pink'],
        ['label' => 'Processing', 'value' => $stats['processing_projects'], 'color' => 'orange'],
        ['label' => 'Failed', 'value' => $stats['failed_projects'], 'color' => 'red'],
    ] as $stat)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">{{ $stat['label'] }}</p>
        <p class="text-2xl font-bold mt-1">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Users --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="font-semibold mb-4">Recent Users</h3>
        <div class="space-y-3">
            @foreach($recentUsers as $user)
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-sm">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700">{{ ucfirst($user->plan) }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
        <h3 class="font-semibold mb-4">Recent Payments</h3>
        <div class="space-y-3">
            @foreach($recentPayments as $payment)
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-sm">{{ $payment->user?->name ?? 'Unknown' }}</p>
                    <p class="text-xs text-gray-500">{{ $payment->plan?->name }} - {{ ucfirst($payment->gateway) }}</p>
                </div>
                <span class="text-sm font-bold text-green-600">${{ number_format($payment->amount, 2) }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Logs --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 lg:col-span-2">
        <h3 class="font-semibold mb-4">Recent Activity</h3>
        <div class="space-y-2">
            @foreach($recentLogs as $log)
            <div class="flex items-center text-sm border-b border-gray-100 dark:border-gray-700 pb-2">
                <span class="text-xs text-gray-400 w-36 flex-shrink-0">{{ $log->created_at->format('M d H:i') }}</span>
                <span class="font-medium text-gray-700 dark:text-gray-300 mr-2">{{ $log->user?->name ?? 'System' }}</span>
                <span class="text-gray-500">{{ $log->description }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
