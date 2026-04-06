@extends('layouts.app')
@section('title', $project->title)

@section('content')
<div x-data="sopEditor()" x-init="init()">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-bold">{{ $project->title }}</h1>
                @php
                    $statusColors = ['draft' => 'gray', 'processing' => 'yellow', 'completed' => 'green', 'failed' => 'red'];
                    $color = $statusColors[$project->status] ?? 'gray';
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800 dark:bg-{{ $color }}-900 dark:text-{{ $color }}-300" x-text="status" id="status-badge">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            @if($project->description)
            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $project->description }}</p>
            @endif
            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500 dark:text-gray-400">
                <span>{{ $project->getVideoSizeFormatted() }}</span>
                <span>{{ $project->getVideoDurationFormatted() }}</span>
                <span>{{ $project->frame_count }} frames</span>
                <span>{{ $project->steps->count() }} steps</span>
            </div>
        </div>
        <div class="flex space-x-2 mt-4 md:mt-0">
            @if($project->isCompleted())
            <a href="{{ route('projects.edit', $project) }}" class="px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-sm font-medium">Edit</a>
            @foreach(auth()->user()->getAllowedExportFormats() as $format)
            <a href="{{ route('projects.export', [$project, $format]) }}" class="px-4 py-2 rounded-lg text-white text-sm font-medium {{ $format === 'pdf' ? 'bg-red-600 hover:bg-red-700' : ($format === 'html' ? 'bg-green-600 hover:bg-green-700' : 'bg-blue-600 hover:bg-blue-700') }}">
                {{ strtoupper($format) }}
            </a>
            @endforeach
            @endif
            @if($project->isFailed())
            <form method="POST" action="{{ route('projects.reprocess', $project) }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg text-white bg-yellow-600 hover:bg-yellow-700 text-sm font-medium">Retry Processing</button>
            </form>
            @endif
        </div>
    </div>

    {{-- Processing indicator --}}
    @if($project->isProcessing())
    <div class="bg-yellow-50 dark:bg-yellow-900/30 rounded-xl p-6 mb-8" id="processing-indicator">
        <div class="flex items-center space-x-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-yellow-600"></div>
            <div>
                <h3 class="font-semibold text-yellow-800 dark:text-yellow-300">Processing Video...</h3>
                <p class="text-sm text-yellow-700 dark:text-yellow-400">Extracting frames and generating SOP steps. This may take a few minutes.</p>
            </div>
        </div>
        <div class="mt-4 w-full bg-yellow-200 dark:bg-yellow-800 rounded-full h-2">
            <div class="bg-yellow-600 h-2 rounded-full animate-pulse" style="width: 60%"></div>
        </div>
    </div>
    @endif

    {{-- Error display --}}
    @if($project->isFailed())
    <div class="bg-red-50 dark:bg-red-900/30 rounded-xl p-6 mb-8">
        <h3 class="font-semibold text-red-800 dark:text-red-300">Processing Failed</h3>
        <p class="text-sm text-red-700 dark:text-red-400 mt-1">{{ $project->processing_error }}</p>
    </div>
    @endif

    {{-- SOP Steps --}}
    @if($project->steps->count() > 0)
    <div class="space-y-6">
        @foreach($project->steps as $step)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden" id="step-{{ $step->id }}">
            <div class="flex flex-col md:flex-row">
                @if($step->screenshot_path)
                <div class="md:w-1/3 flex-shrink-0">
                    <img src="{{ asset('storage/' . $step->screenshot_path) }}" alt="Step {{ $step->order }}" class="w-full h-48 md:h-full object-cover" loading="lazy">
                </div>
                @endif
                <div class="flex-1 p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300 text-sm font-bold mr-2">{{ $step->order }}</span>
                            {{ $step->title }}
                        </h3>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $step->description }}</p>
                    @if($step->notes)
                    <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/30 rounded-lg">
                        <p class="text-sm text-blue-800 dark:text-blue-300"><strong>Note:</strong> {{ $step->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@if($project->isProcessing())
@push('scripts')
<script>
function sopEditor() {
    return {
        status: '{{ ucfirst($project->status) }}',
        pollInterval: null,
        init() {
            if (this.status === 'Processing') {
                this.startPolling();
            }
        },
        startPolling() {
            this.pollInterval = setInterval(async () => {
                try {
                    const response = await fetch('{{ route("projects.status", $project) }}');
                    const data = await response.json();
                    this.status = data.status.charAt(0).toUpperCase() + data.status.slice(1);
                    if (data.status === 'completed' || data.status === 'failed') {
                        clearInterval(this.pollInterval);
                        window.location.reload();
                    }
                } catch (e) {
                    console.error('Polling error:', e);
                }
            }, 5000);
        }
    };
}
</script>
@endpush
@endif
@endsection
