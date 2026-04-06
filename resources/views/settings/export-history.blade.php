@extends('layouts.app')
@section('title', 'Export History')

@section('content')
<h1 class="text-2xl font-bold mb-6">Export History</h1>
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Project</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Format</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Size</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Downloads</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($exports as $export)
            <tr>
                <td class="px-6 py-4 text-sm">{{ $export->project?->title ?? 'Deleted' }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded bg-gray-100 dark:bg-gray-700 font-medium">{{ strtoupper($export->format) }}</span></td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $export->getFileSizeFormatted() }}</td>
                <td class="px-6 py-4 text-sm">{{ $export->download_count }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $export->created_at->format('M d, Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No exports yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $exports->links() }}
@endsection
