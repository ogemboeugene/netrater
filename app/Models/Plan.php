<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

/**
 * Plan Model for NetRator WiFi Billing System
 * 
 * Manages billing plans with support for time-based, data-based,
 * hybrid, and subscription models.
 */
class Plan extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * Plan type constants
     */
    const TYPE_TIME = 'time';
    const TYPE_DATA = 'data';
    const TYPE_HYBRID = 'hybrid';
    const TYPE_SUBSCRIPTION = 'subscription';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'duration_minutes',
        'data_limit_mb',
        'bandwidth_limit_kbps',
        'price',
        'currency',
        'is_active',
        'trial_duration_minutes',
        'max_devices',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'duration_minutes' => 'integer',
        'data_limit_mb' => 'integer',
        'bandwidth_limit_kbps' => 'integer',
        'trial_duration_minutes' => 'integer',
        'max_devices' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'price', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the plan's sessions
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    /**
     * Get the plan's payments
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the plan's vouchers
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }

    /**
     * Get the plan's subscriptions
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Scope: Get only active plans
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get plans by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Check if plan is time-based
     */
    public function isTimeBased(): bool
    {
        return $this->type === self::TYPE_TIME;
    }

    /**
     * Check if plan is data-based
     */
    public function isDataBased(): bool
    {
        return $this->type === self::TYPE_DATA;
    }

    /**
     * Check if plan is hybrid
     */
    public function isHybrid(): bool
    {
        return $this->type === self::TYPE_HYBRID;
    }

    /**
     * Check if plan is subscription-based
     */
    public function isSubscription(): bool
    {
        return $this->type === self::TYPE_SUBSCRIPTION;
    }

    /**
     * Check if plan has trial period
     */
    public function hasTrial(): bool
    {
        return $this->trial_duration_minutes > 0;
    }

    /**
     * Get formatted price with currency
     */
    public function getFormattedPriceAttribute(): string
    {
        return $this->currency . ' ' . number_format($this->price, 2);
    }

    /**
     * Get duration in human readable format
     */
    public function getFormattedDurationAttribute(): string
    {
        if (!$this->duration_minutes) {
            return 'Unlimited';
        }

        $hours = intval($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        } else {
            return "{$minutes}m";
        }
    }

    /**
     * Get data limit in human readable format
     */
    public function getFormattedDataLimitAttribute(): string
    {
        if (!$this->data_limit_mb) {
            return 'Unlimited';
        }

        if ($this->data_limit_mb >= 1024) {
            $gb = round($this->data_limit_mb / 1024, 1);
            return $gb . ' GB';
        }

        return $this->data_limit_mb . ' MB';
    }

    /**
     * Get bandwidth limit in human readable format
     */
    public function getFormattedBandwidthLimitAttribute(): string
    {
        if (!$this->bandwidth_limit_kbps) {
            return 'Unlimited';
        }

        if ($this->bandwidth_limit_kbps >= 1024) {
            $mbps = round($this->bandwidth_limit_kbps / 1024, 1);
            return $mbps . ' Mbps';
        }

        return $this->bandwidth_limit_kbps . ' Kbps';
    }

    /**
     * Calculate remaining time for a session
     */
    public function calculateRemainingTime(int $usedMinutes): int
    {
        if (!$this->duration_minutes) {
            return -1; // Unlimited
        }

        return max(0, $this->duration_minutes - $usedMinutes);
    }

    /**
     * Calculate remaining data for a session
     */
    public function calculateRemainingData(int $usedMb): int
    {
        if (!$this->data_limit_mb) {
            return -1; // Unlimited
        }

        return max(0, $this->data_limit_mb - $usedMb);
    }

    /**
     * Check if usage exceeds plan limits
     */
    public function isUsageExceeded(int $usedMinutes, int $usedMb): bool
    {
        $timeExceeded = $this->duration_minutes && $usedMinutes >= $this->duration_minutes;
        $dataExceeded = $this->data_limit_mb && $usedMb >= $this->data_limit_mb;

        if ($this->isHybrid()) {
            return $timeExceeded || $dataExceeded;
        } elseif ($this->isTimeBased()) {
            return $timeExceeded;
        } elseif ($this->isDataBased()) {
            return $dataExceeded;
        }

        return false;
    }

    /**
     * Get popular plans (most used)
     */
    public static function getPopularPlans(int $limit = 5)
    {
        return static::withCount('sessions')
            ->active()
            ->orderBy('sessions_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
