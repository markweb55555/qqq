@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <a href="{{ route('projects.create') }}" class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Project
    </a>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    @foreach([
        ['label' => 'Total Projects', 'value' => $stats['total_projects'], 'color' => 'blue'],
        ['label' => 'Completed', 'value' => $stats['completed_projects'], 'color' => 'green'],
        ['label' => 'Processing', 'value' => $stats['processing_projects'], 'color' => 'yellow'],
        ['label' => 'Videos Left', 'value' => $stats['videos_remaining'], 'color' => 'purple'],
        ['label' => 'Total Exports', 'value' => $stats['total_exports'], 'color' => 'indigo'],
    ] as $stat)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">{{ $stat['label'] }}</p>
        <p class="text-2xl font-bold mt-1">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Projects Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($projects as $project)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
        <div class="p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold truncate">{{ $project->title }}</h3>
                @php
                    $statusColors = ['draft' => 'gray', 'processing' => 'yellow', 'completed' => 'green', 'failed' => 'red'];
                    $color = $statusColors[$project->status] ?? 'gray';
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800 dark:bg-{{ $color }}-900 dark:text-{{ $color }}-300">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            @if($project->description)
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3 line-clamp-2">{{ $project->description }}</p>
            @endif
            <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 space-x-4">
                <span>{{ $project->steps_count ?? 0 }} steps</span>
                <span>{{ $project->getVideoSizeFormatted() }}</span>
                <span>{{ $project->created_at->diffForHumans() }}</span>
            </div>
        </div>
        <div class="px-5 py-3 bg-gray-50 dark:bg-gray-700/50 flex justify-between items-center">
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-primary-600 hover:text-primary-500 font-medium">View SOP</a>
            @if($project->isCompleted())
            <div class="flex space-x-2">
                <a href="{{ route('projects.export', [$project, 'pdf']) }}" class="text-xs px-2 py-1 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded">PDF</a>
                <a href="{{ route('projects.export', [$project, 'markdown']) }}" class="text-xs px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 rounded">MD</a>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-16">
        <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">No projects yet</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-1">Upload your first video to generate an SOP.</p>
        <a href="{{ route('projects.create') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">Create Your First SOP</a>
    </div>
    @endforelse
</div>

{{ $projects->links() }}
@endsection
