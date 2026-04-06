@extends('layouts.app')
@section('title', 'New Project')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Create New SOP Project</h1>

    <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-6">
        @csrf

        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Project Title</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., How to Configure WooCommerce Shipping"
                   class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 px-4 py-2.5">
            @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Optional)</label>
            <textarea id="description" name="description" rows="3" placeholder="Brief description of the process..."
                      class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 px-4 py-2.5">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="language" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Output Language</label>
            <select id="language" name="language" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 px-4 py-2.5">
                @foreach($languages as $code => $name)
                <option value="{{ $code }}" {{ old('language', 'en') === $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            @error('language') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div x-data="{ fileName: '', fileSize: '', dragging: false }">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Video</label>
            <div @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="dragging = false; const f = $event.dataTransfer.files[0]; if(f) { $refs.fileInput.files = $event.dataTransfer.files; fileName = f.name; fileSize = (f.size / 1048576).toFixed(1) + ' MB'; }"
                 :class="{ 'border-primary-500 bg-primary-50 dark:bg-primary-900/20': dragging }"
                 class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl hover:border-primary-500 transition-colors cursor-pointer"
                 @click="$refs.fileInput.click()">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <div class="mt-2">
                        <template x-if="!fileName">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Drag & drop your video or <span class="text-primary-600 font-medium">browse files</span></p>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">MP4, WebM, MOV up to {{ config('visionsop.upload.max_video_size_mb') }}MB</p>
                            </div>
                        </template>
                        <template x-if="fileName">
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="fileName"></p>
                                <p class="text-xs text-gray-500" x-text="fileSize"></p>
                            </div>
                        </template>
                    </div>
                </div>
                <input x-ref="fileInput" type="file" name="video" accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov" class="hidden"
                       @change="const f = $event.target.files[0]; if(f) { fileName = f.name; fileSize = (f.size / 1048576).toFixed(1) + ' MB'; }">
            </div>
            @error('video') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 font-medium">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-lg text-white bg-primary-600 hover:bg-primary-700 font-medium">
                Upload & Process
            </button>
        </div>
    </form>
</div>
@endsection
