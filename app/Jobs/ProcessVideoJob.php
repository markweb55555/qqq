<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\SopStep;
use App\Models\SystemLog;
use App\Services\AI\AIServiceInterface;
use App\Services\FFmpegService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 600; // 10 minutes
    public int $maxExceptions = 1;

    public function __construct(
        private readonly Project $project
    ) {
        $this->onQueue('video-processing');
    }

    public function handle(FFmpegService $ffmpeg, AIServiceInterface $aiService): void
    {
        $project = $this->project;

        try {
            $project->markAsProcessing();

            SystemLog::log(
                'video.processing.started',
                "Started processing video for project: {$project->title}",
                $project->user_id,
                'project',
                $project->id
            );

            // Step 1: Get video duration
            $duration = $ffmpeg->getVideoDuration($project->video_path);
            $project->update(['video_duration' => $duration]);

            // Step 2: Extract frames
            $outputDir = "frames/{$project->id}";
            $framePaths = $ffmpeg->extractFrames($project->video_path, $outputDir);

            $project->update(['frame_count' => count($framePaths)]);

            Log::info("Extracted {$project->frame_count} frames for project {$project->id}");

            // Step 3: Create thumbnails for each frame
            $thumbnailDir = "frames/{$project->id}/thumbnails";
            $thumbnailPaths = [];
            foreach ($framePaths as $framePath) {
                $thumbnailPath = $thumbnailDir . '/' . basename($framePath);
                $ffmpeg->createThumbnail($framePath, $thumbnailPath);
                $thumbnailPaths[] = $thumbnailPath;
            }

            // Step 4: Send frames to AI for analysis
            // Process in batches if there are too many frames
            $batchSize = 20;
            $allSteps = [];

            if (count($framePaths) <= $batchSize) {
                $allSteps = $aiService->analyzeFrames($framePaths, $project->language);
            } else {
                $batches = array_chunk($framePaths, $batchSize);
                $stepOffset = 0;

                foreach ($batches as $batch) {
                    $batchSteps = $aiService->analyzeFrames($batch, $project->language);
                    foreach ($batchSteps as &$step) {
                        $step['step_number'] = ($step['step_number'] ?? 0) + $stepOffset;
                    }
                    $stepOffset += count($batchSteps);
                    $allSteps = array_merge($allSteps, $batchSteps);
                }
            }

            // Step 5: Save SOP steps
            foreach ($allSteps as $index => $stepData) {
                // Map frame to step (distribute frames across steps)
                $frameIndex = min(
                    (int) round($index * count($framePaths) / max(count($allSteps), 1)),
                    count($framePaths) - 1
                );

                SopStep::create([
                    'project_id' => $project->id,
                    'order' => $index + 1,
                    'title' => $stepData['title'] ?? "Step " . ($index + 1),
                    'description' => $stepData['description'] ?? '',
                    'notes' => $stepData['notes'] ?? null,
                    'screenshot_path' => $framePaths[$frameIndex] ?? null,
                    'screenshot_thumbnail_path' => $thumbnailPaths[$frameIndex] ?? null,
                    'timestamp_start' => $frameIndex * config('visionsop.ffmpeg.frame_interval'),
                    'ai_metadata' => $stepData,
                ]);
            }

            // Step 6: Mark project as completed
            $project->markAsCompleted();

            // Increment user's video usage
            $project->user->incrementVideoUsage();

            SystemLog::log(
                'video.processing.completed',
                "Completed processing video for project: {$project->title} ({$project->steps()->count()} steps)",
                $project->user_id,
                'project',
                $project->id
            );

        } catch (\Exception $e) {
            Log::error('Video processing failed', [
                'project_id' => $project->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $project->markAsFailed($e->getMessage());

            SystemLog::log(
                'video.processing.failed',
                "Failed to process video: {$e->getMessage()}",
                $project->user_id,
                'project',
                $project->id,
                ['error' => $e->getMessage()]
            );

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->project->markAsFailed($exception->getMessage());
    }
}
