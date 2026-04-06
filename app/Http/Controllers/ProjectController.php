<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessVideoJob;
use App\Models\Project;
use App\Models\SopStep;
use App\Models\SystemLog;
use App\Services\ExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function create(): View
    {
        $languages = config('visionsop.languages');
        return view('projects.create', compact('languages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $maxSize = config('visionsop.upload.max_video_size_mb') * 1024;
        $allowedMimes = implode(',', config('visionsop.upload.allowed_mimes'));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'language' => ['required', 'string', 'max:5'],
            'video' => ['required', 'file', "mimetypes:{$allowedMimes}", "max:{$maxSize}"],
        ]);

        $user = $request->user();

        // Check upload limits
        if (!$user->canUploadVideo()) {
            return back()->with('error', 'You have reached your monthly video limit. Please upgrade your plan.');
        }

        // Store the video
        $videoPath = $request->file('video')->store('videos/' . $user->id, 'local');

        $project = Project::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'language' => $validated['language'],
            'status' => 'draft',
            'video_path' => $videoPath,
            'video_original_name' => $request->file('video')->getClientOriginalName(),
            'video_size' => $request->file('video')->getSize(),
        ]);

        // Dispatch the processing job
        ProcessVideoJob::dispatch($project);

        SystemLog::log(
            'project.created',
            "New project created: {$project->title}",
            $user->id,
            'project',
            $project->id
        );

        return redirect()->route('projects.show', $project)
            ->with('success', 'Video uploaded successfully! Processing will begin shortly.');
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorizeProject($request, $project);

        $project->load(['steps' => function ($query) {
            $query->orderBy('order');
        }]);

        return view('projects.show', compact('project'));
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorizeProject($request, $project);

        $project->load(['steps' => function ($query) {
            $query->orderBy('order');
        }]);

        $languages = config('visionsop.languages');

        return view('projects.edit', compact('project', 'languages'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProject($request, $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProject($request, $project);

        // Clean up files
        if ($project->video_path) {
            Storage::disk('local')->delete($project->video_path);
        }

        // Delete frame files
        Storage::disk('public')->deleteDirectory("frames/{$project->id}");

        $project->delete();

        SystemLog::log(
            'project.deleted',
            "Project deleted: {$project->title}",
            $request->user()->id,
            'project',
            $project->id
        );

        return redirect()->route('dashboard')
            ->with('success', 'Project deleted successfully.');
    }

    /**
     * Get project processing status (for AJAX polling).
     */
    public function status(Request $request, Project $project): JsonResponse
    {
        $this->authorizeProject($request, $project);

        return response()->json([
            'status' => $project->status,
            'step_count' => $project->steps()->count(),
            'error' => $project->processing_error,
            'processed_at' => $project->processed_at?->toISOString(),
        ]);
    }

    /**
     * Update a single SOP step.
     */
    public function updateStep(Request $request, Project $project, SopStep $step): JsonResponse
    {
        $this->authorizeProject($request, $project);

        if ($step->project_id !== $project->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $step->update($validated);

        return response()->json(['success' => true, 'step' => $step->fresh()]);
    }

    /**
     * Delete a SOP step.
     */
    public function deleteStep(Request $request, Project $project, SopStep $step): JsonResponse
    {
        $this->authorizeProject($request, $project);

        if ($step->project_id !== $project->id) {
            abort(403);
        }

        $step->delete();

        // Reorder remaining steps
        $project->steps()->orderBy('order')->get()->each(function ($s, $index) {
            $s->update(['order' => $index + 1]);
        });

        return response()->json(['success' => true]);
    }

    /**
     * Add a new SOP step.
     */
    public function addStep(Request $request, Project $project): JsonResponse
    {
        $this->authorizeProject($request, $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
        ]);

        $maxOrder = $project->steps()->max('order') ?? 0;

        $step = SopStep::create([
            'project_id' => $project->id,
            'order' => $validated['order'] ?? ($maxOrder + 1),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json(['success' => true, 'step' => $step]);
    }

    /**
     * Reorder SOP steps.
     */
    public function reorderSteps(Request $request, Project $project): JsonResponse
    {
        $this->authorizeProject($request, $project);

        $validated = $request->validate([
            'steps' => ['required', 'array'],
            'steps.*.id' => ['required', 'integer', 'exists:sop_steps,id'],
            'steps.*.order' => ['required', 'integer', 'min:1'],
        ]);

        foreach ($validated['steps'] as $stepData) {
            SopStep::where('id', $stepData['id'])
                ->where('project_id', $project->id)
                ->update(['order' => $stepData['order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Export project in specified format.
     */
    public function export(Request $request, Project $project, string $format): mixed
    {
        $this->authorizeProject($request, $project);

        $user = $request->user();
        $allowedFormats = $user->getAllowedExportFormats();

        if (!in_array($format, $allowedFormats)) {
            return back()->with('error', "Export format '{$format}' is not available on your plan. Please upgrade.");
        }

        $exportService = app(ExportService::class);
        $planConfig = config("visionsop.plans.{$user->plan}");
        $withWatermark = $planConfig['watermark'] ?? false;

        $export = match ($format) {
            'pdf' => $exportService->exportPdf($project, $withWatermark),
            'markdown' => $exportService->exportMarkdown($project),
            'html' => $exportService->exportHtml($project),
            default => abort(400, 'Invalid export format'),
        };

        SystemLog::log(
            'project.exported',
            "Project exported as {$format}: {$project->title}",
            $user->id,
            'export',
            $export->id
        );

        return Storage::disk('public')->download($export->file_path);
    }

    /**
     * Reprocess a failed or completed project.
     */
    public function reprocess(Request $request, Project $project): RedirectResponse
    {
        $this->authorizeProject($request, $project);

        if (!$request->user()->canUploadVideo()) {
            return back()->with('error', 'You have reached your monthly video limit.');
        }

        // Delete existing steps
        $project->steps()->delete();

        // Re-dispatch processing
        ProcessVideoJob::dispatch($project);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Video reprocessing started.');
    }

    private function authorizeProject(Request $request, Project $project): void
    {
        if ($project->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403, 'Unauthorized access to this project.');
        }
    }
}
