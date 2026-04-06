<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'order',
        'title',
        'description',
        'notes',
        'screenshot_path',
        'screenshot_thumbnail_path',
        'timestamp_start',
        'timestamp_end',
        'ai_metadata',
    ];

    protected $casts = [
        'order' => 'integer',
        'timestamp_start' => 'float',
        'timestamp_end' => 'float',
        'ai_metadata' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getScreenshotUrl(): ?string
    {
        if (!$this->screenshot_path) {
            return null;
        }

        return asset('storage/' . $this->screenshot_path);
    }

    public function getThumbnailUrl(): ?string
    {
        if (!$this->screenshot_thumbnail_path) {
            return $this->getScreenshotUrl();
        }

        return asset('storage/' . $this->screenshot_thumbnail_path);
    }
}
