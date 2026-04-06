<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class FFmpegService
{
    private string $ffmpegBinary;
    private string $ffprobeBinary;
    private int $frameInterval;
    private int $frameQuality;
    private int $maxFrames;

    public function __construct()
    {
        $this->ffmpegBinary = config('visionsop.ffmpeg.binary', '/usr/bin/ffmpeg');
        $this->ffprobeBinary = config('visionsop.ffmpeg.ffprobe', '/usr/bin/ffprobe');
        $this->frameInterval = config('visionsop.ffmpeg.frame_interval', 3);
        $this->frameQuality = config('visionsop.ffmpeg.frame_quality', 2);
        $this->maxFrames = config('visionsop.ffmpeg.max_frames', 50);
    }

    /**
     * Get video duration in seconds.
     */
    public function getVideoDuration(string $videoPath): float
    {
        $fullPath = Storage::disk('local')->path($videoPath);

        $command = sprintf(
            '%s -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 %s 2>&1',
            escapeshellarg($this->ffprobeBinary),
            escapeshellarg($fullPath)
        );

        $output = shell_exec($command);

        if ($output === null || !is_numeric(trim($output))) {
            Log::error('Failed to get video duration', ['path' => $videoPath, 'output' => $output]);
            throw new RuntimeException('Could not determine video duration');
        }

        return (float) trim($output);
    }

    /**
     * Extract frames from video at regular intervals.
     *
     * @return array Array of relative paths to extracted frames
     */
    public function extractFrames(string $videoPath, string $outputDir): array
    {
        $fullVideoPath = Storage::disk('local')->path($videoPath);

        // Ensure output directory exists
        Storage::disk('public')->makeDirectory($outputDir);
        $fullOutputDir = Storage::disk('public')->path($outputDir);

        $duration = $this->getVideoDuration($videoPath);
        $interval = $this->frameInterval;

        // If too many frames would be generated, increase the interval
        $estimatedFrames = (int) ceil($duration / $interval);
        if ($estimatedFrames > $this->maxFrames) {
            $interval = (int) ceil($duration / $this->maxFrames);
        }

        $command = sprintf(
            '%s -i %s -vf "fps=1/%d,scale=1280:-1" -q:v %d %s/frame_%%04d.jpg 2>&1',
            escapeshellarg($this->ffmpegBinary),
            escapeshellarg($fullVideoPath),
            $interval,
            $this->frameQuality,
            escapeshellarg($fullOutputDir)
        );

        $output = shell_exec($command);

        // Collect extracted frames
        $frames = [];
        $files = glob($fullOutputDir . '/frame_*.jpg');

        if (empty($files)) {
            Log::error('No frames extracted', ['command' => $command, 'output' => $output]);
            throw new RuntimeException('Failed to extract frames from video');
        }

        sort($files);

        foreach ($files as $file) {
            $frames[] = $outputDir . '/' . basename($file);
        }

        Log::info('Frames extracted', ['count' => count($frames), 'interval' => $interval]);

        return $frames;
    }

    /**
     * Extract frames using scene change detection.
     *
     * @return array Array of relative paths to extracted frames
     */
    public function extractFramesBySceneChange(string $videoPath, string $outputDir, float $threshold = 0.3): array
    {
        $fullVideoPath = Storage::disk('local')->path($videoPath);

        Storage::disk('public')->makeDirectory($outputDir);
        $fullOutputDir = Storage::disk('public')->path($outputDir);

        $command = sprintf(
            '%s -i %s -vf "select=gt(scene\,%s),scale=1280:-1" -vsync vfr -q:v %d %s/scene_%%04d.jpg 2>&1',
            escapeshellarg($this->ffmpegBinary),
            escapeshellarg($fullVideoPath),
            $threshold,
            $this->frameQuality,
            escapeshellarg($fullOutputDir)
        );

        $output = shell_exec($command);

        $frames = [];
        $files = glob($fullOutputDir . '/scene_*.jpg');

        if (empty($files)) {
            // Fallback to regular interval extraction
            Log::warning('Scene detection found no frames, falling back to interval extraction');
            return $this->extractFrames($videoPath, $outputDir);
        }

        sort($files);

        // Limit to max frames
        if (count($files) > $this->maxFrames) {
            $step = count($files) / $this->maxFrames;
            $selectedFiles = [];
            for ($i = 0; $i < $this->maxFrames; $i++) {
                $selectedFiles[] = $files[(int) ($i * $step)];
            }
            $files = $selectedFiles;
        }

        foreach ($files as $file) {
            $frames[] = $outputDir . '/' . basename($file);
        }

        Log::info('Scene-change frames extracted', ['count' => count($frames)]);

        return $frames;
    }

    /**
     * Generate a thumbnail from the video.
     */
    public function generateThumbnail(string $videoPath, string $outputPath, int $seconds = 1): bool
    {
        $fullVideoPath = Storage::disk('local')->path($videoPath);
        $outputDir = dirname($outputPath);

        Storage::disk('public')->makeDirectory($outputDir);
        $fullOutputPath = Storage::disk('public')->path($outputPath);

        $command = sprintf(
            '%s -i %s -ss %d -vframes 1 -q:v 2 -vf scale=320:-1 %s 2>&1',
            escapeshellarg($this->ffmpegBinary),
            escapeshellarg($fullVideoPath),
            $seconds,
            escapeshellarg($fullOutputPath)
        );

        shell_exec($command);

        return file_exists($fullOutputPath);
    }

    /**
     * Create optimized thumbnails from frame images.
     */
    public function createThumbnail(string $sourcePath, string $outputPath, int $width = 320): bool
    {
        $fullSourcePath = Storage::disk('public')->path($sourcePath);
        $outputDir = dirname($outputPath);

        Storage::disk('public')->makeDirectory($outputDir);
        $fullOutputPath = Storage::disk('public')->path($outputPath);

        $command = sprintf(
            '%s -i %s -vf scale=%d:-1 -q:v 4 %s 2>&1',
            escapeshellarg($this->ffmpegBinary),
            escapeshellarg($fullSourcePath),
            $width,
            escapeshellarg($fullOutputPath)
        );

        shell_exec($command);

        return file_exists($fullOutputPath);
    }
}
