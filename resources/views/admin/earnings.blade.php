@extends('layouts.admin')
@section('title', 'Earnings')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4"><p class="text-xs text-gray-500 uppercase">Total Revenue</p><p class="text-2xl font-bold text-green-600">${{ number_format($totalRevenue, 2) }}</p></div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4"><p class="text-xs text-gray-500 uppercase">Period Revenue ({{ $period }}d)</p><p class="text-2xl font-bold">${{ number_format($periodRevenue, 2) }}</p></div>
    </div>
    <form class="flex space-x-2">
        <select name="period" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 text-sm">
            @foreach([7 => '7 days', 30 => '30 days', 90 => '90 days', 365 => '1 year'] as $days => $label)
            <option value="{{ $days }}" {{ $period == $days ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm">Apply</button>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transactions</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($payments as $day)
            <tr>
                <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($day->date)->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-sm">{{ $day->count }}</td>
                <td class="px-6 py-4 text-sm font-bold text-green-600">${{ number_format($day->total, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">No earnings data for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
