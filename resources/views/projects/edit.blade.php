@extends('layouts.app')
@section('title', 'Edit: ' . $project->title)

@section('content')
<div x-data="stepEditor()">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold">Edit SOP</h1>
            <p class="text-gray-600 dark:text-gray-400">{{ $project->title }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-sm font-medium">Back to View</a>
        </div>
    </div>

    {{-- Project Details Form --}}
    <form method="POST" action="{{ route('projects.update', $project) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-8">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 px-4 py-2.5">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                <input type="text" name="description" value="{{ old('description', $project->description) }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500 px-4 py-2.5">
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button type="submit" class="px-4 py-2 rounded-lg text-white bg-primary-600 hover:bg-primary-700 text-sm font-medium">Save Details</button>
        </div>
    </form>

    {{-- Steps Editor --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">SOP Steps</h2>
        <button @click="showAddModal = true" class="px-4 py-2 rounded-lg text-white bg-green-600 hover:bg-green-700 text-sm font-medium">+ Add Step</button>
    </div>

    <div id="steps-container" class="space-y-4">
        @foreach($project->steps as $step)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 step-item" data-step-id="{{ $step->id }}" draggable="true"
             @dragstart="dragStart($event, {{ $step->id }})" @dragover.prevent @drop="drop($event, {{ $step->id }})">
            <div class="flex items-start space-x-4">
                <div class="cursor-move text-gray-400 hover:text-gray-600 pt-1">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM7 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM13 14a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                </div>
                @if($step->screenshot_path)
                <img src="{{ asset('storage/' . ($step->screenshot_thumbnail_path ?? $step->screenshot_path)) }}" alt="Step {{ $step->order }}" class="w-24 h-16 object-cover rounded" loading="lazy">
                @endif
                <div class="flex-1" x-data="{ editing: false }">
                    <div x-show="!editing">
                        <h4 class="font-semibold"><span class="text-primary-600">{{ $step->order }}.</span> {{ $step->title }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 line-clamp-2">{{ $step->description }}</p>
                        @if($step->notes) <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">Note: {{ $step->notes }}</p> @endif
                    </div>
                    <div x-show="editing" x-cloak class="space-y-2">
                        <input type="text" x-ref="editTitle{{ $step->id }}" value="{{ $step->title }}" class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm px-3 py-1.5" placeholder="Step title">
                        <textarea x-ref="editDesc{{ $step->id }}" rows="3" class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm px-3 py-1.5" placeholder="Description">{{ $step->description }}</textarea>
                        <input type="text" x-ref="editNotes{{ $step->id }}" value="{{ $step->notes }}" class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm px-3 py-1.5" placeholder="Notes (optional)">
                        <div class="flex space-x-2">
                            <button @click="saveStep({{ $step->id }}, $refs.editTitle{{ $step->id }}.value, $refs.editDesc{{ $step->id }}.value, $refs.editNotes{{ $step->id }}.value); editing = false" class="px-3 py-1 text-xs rounded bg-primary-600 text-white hover:bg-primary-700">Save</button>
                            <button @click="editing = false" class="px-3 py-1 text-xs rounded bg-gray-200 dark:bg-gray-600 hover:bg-gray-300">Cancel</button>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-1">
                    <button @click="$el.closest('.step-item').querySelector('[x-data]').__x.$data.editing = true" class="p-1.5 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button @click="deleteStep({{ $step->id }})" class="p-1.5 rounded hover:bg-red-100 dark:hover:bg-red-900 text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Add Step Modal --}}
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 w-full max-w-lg mx-4" @click.away="showAddModal = false">
            <h3 class="text-lg font-semibold mb-4">Add New Step</h3>
            <div class="space-y-3">
                <input x-model="newStep.title" type="text" placeholder="Step Title" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
                <textarea x-model="newStep.description" rows="4" placeholder="Step Description" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5"></textarea>
                <input x-model="newStep.notes" type="text" placeholder="Notes (optional)" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-2.5">
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <button @click="showAddModal = false" class="px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 text-sm font-medium">Cancel</button>
                <button @click="addStep()" class="px-4 py-2 rounded-lg bg-primary-600 text-white text-sm font-medium hover:bg-primary-700">Add Step</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function stepEditor() {
    return {
        showAddModal: false,
        draggedId: null,
        newStep: { title: '', description: '', notes: '' },

        dragStart(e, id) { this.draggedId = id; e.dataTransfer.effectAllowed = 'move'; },
        drop(e, targetId) {
            if (this.draggedId === targetId) return;
            this.reorderAfterDrop(this.draggedId, targetId);
        },

        async saveStep(id, title, description, notes) {
            await fetch(`/projects/{{ $project->id }}/steps/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ title, description, notes })
            });
            window.location.reload();
        },

        async deleteStep(id) {
            if (!confirm('Delete this step?')) return;
            await fetch(`/projects/{{ $project->id }}/steps/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
            document.querySelector(`[data-step-id="${id}"]`).remove();
        },

        async addStep() {
            if (!this.newStep.title || !this.newStep.description) return;
            await fetch(`/projects/{{ $project->id }}/steps`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify(this.newStep)
            });
            this.showAddModal = false;
            window.location.reload();
        },

        async reorderAfterDrop(draggedId, targetId) {
            const items = [...document.querySelectorAll('.step-item')];
            const ids = items.map(el => parseInt(el.dataset.stepId));
            const fromIdx = ids.indexOf(draggedId);
            const toIdx = ids.indexOf(targetId);
            ids.splice(fromIdx, 1);
            ids.splice(toIdx, 0, draggedId);
            const steps = ids.map((id, i) => ({ id, order: i + 1 }));
            await fetch(`/projects/{{ $project->id }}/steps/reorder`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ steps })
            });
            window.location.reload();
        }
    };
}
</script>
@endpush
@endsection
