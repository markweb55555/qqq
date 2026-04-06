<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'plan',
        'stripe_customer_id',
        'stripe_subscription_id',
        'paypal_subscription_id',
        'plan_expires_at',
        'videos_used_this_month',
        'usage_reset_at',
        'preferred_language',
        'theme',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'stripe_customer_id',
        'stripe_subscription_id',
        'paypal_subscription_id',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'plan_expires_at' => 'datetime',
        'usage_reset_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function exports(): HasMany
    {
        return $this->hasMany(Export::class);
    }

    public function systemLogs(): HasMany
    {
        return $this->hasMany(SystemLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPro(): bool
    {
        return in_array($this->plan, ['pro', 'lifetime']);
    }

    public function isLifetime(): bool
    {
        return $this->plan === 'lifetime';
    }

    public function hasActivePlan(): bool
    {
        if ($this->plan === 'free') {
            return true;
        }

        if ($this->plan === 'lifetime') {
            return true;
        }

        return $this->plan_expires_at && $this->plan_expires_at->isFuture();
    }

    public function canUploadVideo(): bool
    {
        $planConfig = config("visionsop.plans.{$this->plan}", config('visionsop.plans.free'));
        $maxVideos = $planConfig['max_videos_per_month'];

        if ($maxVideos === -1) {
            return true;
        }

        return $this->videos_used_this_month < $maxVideos;
    }

    public function getMaxVideoDurationMinutes(): int
    {
        $planConfig = config("visionsop.plans.{$this->plan}", config('visionsop.plans.free'));
        return $planConfig['max_video_duration_minutes'];
    }

    public function getAllowedExportFormats(): array
    {
        $planConfig = config("visionsop.plans.{$this->plan}", config('visionsop.plans.free'));
        return $planConfig['export_formats'];
    }

    public function incrementVideoUsage(): void
    {
        $this->increment('videos_used_this_month');
    }

    public function resetMonthlyUsage(): void
    {
        $this->update([
            'videos_used_this_month' => 0,
            'usage_reset_at' => now(),
        ]);
    }
}
