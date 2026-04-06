<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'price_lifetime',
        'max_videos_per_month',
        'max_video_duration_minutes',
        'export_formats',
        'watermark',
        'priority_processing',
        'custom_branding',
        'api_access',
        'stripe_price_monthly_id',
        'stripe_price_yearly_id',
        'paypal_plan_monthly_id',
        'paypal_plan_yearly_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'export_formats' => 'array',
        'watermark' => 'boolean',
        'priority_processing' => 'boolean',
        'custom_branding' => 'boolean',
        'api_access' => 'boolean',
        'is_active' => 'boolean',
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'price_lifetime' => 'decimal:2',
    ];

    public function isFree(): bool
    {
        return $this->slug === 'free';
    }

    public function isUnlimited(): bool
    {
        return $this->max_videos_per_month === -1;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
