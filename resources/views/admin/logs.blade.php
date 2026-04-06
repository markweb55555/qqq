@extends('layouts.admin')
@section('title', 'System Logs')

@section('content')
<div class="mb-4">
    <form class="flex space-x-2"><input type="text" name="action" value="{{ request('action') }}" placeholder="Filter by action..." class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2 text-sm"><button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg text-sm">Filter</button></form>
</div>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700"><tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
            @foreach($logs as $log)
            <tr>
                <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $log->created_at->format('M d H:i:s') }}</td>
                <td class="px-4 py-3">{{ $log->user?->name ?? 'System' }}</td>
                <td class="px-4 py-3"><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 font-mono">{{ $log->action }}</span></td>
                <td class="px-4 py-3 text-gray-600 dark:text-gray-400 max-w-md truncate">{{ $log->description }}</td>
                <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ $log->ip_address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $logs->links() }}
@endsection
