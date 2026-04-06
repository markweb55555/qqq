@extends('layouts.app')
@section('title', 'Payment History')

@section('content')
<h1 class="text-2xl font-bold mb-6">Payment History</h1>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Plan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Amount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Gateway</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($payments as $payment)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $payment->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-sm font-medium">{{ $payment->plan?->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-sm">${{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                <td class="px-6 py-4 text-sm">{{ ucfirst($payment->gateway) }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full font-medium {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">{{ ucfirst($payment->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No payments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $payments->links() }}
@endsection
