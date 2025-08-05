<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

/**
 * Session Model for NetRator WiFi Billing System
 * 
 * Tracks user sessions with real-time usage monitoring,
 * device information, and session control capabilities.
 */
class Session extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * Session status constants
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';

    /**
     * Termination reason constants
     */
    const TERMINATION_TIME_LIMIT = 'time_limit_reached';
    const TERMINATION_DATA_LIMIT = 'data_limit_reached';
    const TERMINATION_ADMIN = 'admin_termination';
    const TERMINATION_USER = 'user_logout';
    const TERMINATION_SYSTEM = 'system_cleanup';
    const TERMINATION_PAYMENT_FAILED = 'payment_failed';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'plan_id',
        'router_id',
        'mac_address',
        'ip_address',
        'user_agent',
        'started_at',
        'ended_at',
        'duration_minutes',
        'data_used_mb',
        'status',
        'termination_reason',
        'location',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
        'data_used_mb' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'duration_minutes', 'data_used_mb', 'termination_reason'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the session's user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the session's plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the session's router
     */
    public function router(): BelongsTo
    {
        return $this->belongsTo(Router::class);
    }

    /**
     * Scope: Get only active sessions
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope: Get sessions by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Get sessions for a specific router
     */
    public function scopeForRouter($query, string $routerId)
    {
        return $query->where('router_id', $routerId);
    }

    /**
     * Scope: Get sessions within date range
     */
    public function scopeBetweenDates($query, Carbon $startDate, Carbon $endDate)
    {
        return $query->whereBetween('started_at', [$startDate, $endDate]);
    }

    /**
     * Check if session is active
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if session is expired
     */
    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    /**
     * Check if session is terminated
     */
    public function isTerminated(): bool
    {
        return $this->status === self::STATUS_TERMINATED;
    }

    /**
     * Get current session duration in minutes
     */
    public function getCurrentDuration(): int
    {
        if (!$this->isActive()) {
            return $this->duration_minutes;
        }

        return (int) $this->started_at->diffInMinutes(now());
    }

    /**
     * Get remaining time in minutes
     */
    public function getRemainingTime(): int
    {
        if (!$this->plan->duration_minutes) {
            return -1; // Unlimited
        }

        return max(0, $this->plan->duration_minutes - $this->getCurrentDuration());
    }

    /**
     * Get remaining data in MB
     */
    public function getRemainingData(): int
    {
        if (!$this->plan->data_limit_mb) {
            return -1; // Unlimited
        }

        return max(0, $this->plan->data_limit_mb - $this->data_used_mb);
    }

    /**
     * Check if session should be terminated due to limits
     */
    public function shouldTerminate(): bool
    {
        return $this->plan->isUsageExceeded($this->getCurrentDuration(), $this->data_used_mb);
    }

    /**
     * Terminate the session
     */
    public function terminate(string $reason = self::TERMINATION_SYSTEM): bool
    {
        return $this->update([
            'status' => self::STATUS_TERMINATED,
            'ended_at' => now(),
            'duration_minutes' => $this->getCurrentDuration(),
            'termination_reason' => $reason,
        ]);
    }

    /**
     * Expire the session
     */
    public function expire(): bool
    {
        $reason = self::TERMINATION_TIME_LIMIT;
        
        if ($this->plan->isDataBased() && $this->data_used_mb >= $this->plan->data_limit_mb) {
            $reason = self::TERMINATION_DATA_LIMIT;
        }

        return $this->update([
            'status' => self::STATUS_EXPIRED,
            'ended_at' => now(),
            'duration_minutes' => $this->getCurrentDuration(),
            'termination_reason' => $reason,
        ]);
    }

    /**
     * Update data usage
     */
    public function updateDataUsage(int $dataUsedMb): bool
    {
        return $this->update(['data_used_mb' => $dataUsedMb]);
    }

    /**
     * Get session usage percentage for time
     */
    public function getTimeUsagePercentage(): float
    {
        if (!$this->plan->duration_minutes) {
            return 0;
        }

        return min(100, ($this->getCurrentDuration() / $this->plan->duration_minutes) * 100);
    }

    /**
     * Get session usage percentage for data
     */
    public function getDataUsagePercentage(): float
    {
        if (!$this->plan->data_limit_mb) {
            return 0;
        }

        return min(100, ($this->data_used_mb / $this->plan->data_limit_mb) * 100);
    }

    /**
     * Get device information from user agent
     */
    public function getDeviceInfo(): array
    {
        $userAgent = $this->user_agent ?? '';
        
        return [
            'device_type' => $this->detectDeviceType($userAgent),
            'browser' => $this->detectBrowser($userAgent),
            'os' => $this->detectOperatingSystem($userAgent),
        ];
    }

    /**
     * Detect device type from user agent
     */
    private function detectDeviceType(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (strpos($userAgent, 'mobile') !== false || strpos($userAgent, 'android') !== false) {
            return 'Mobile';
        } elseif (strpos($userAgent, 'tablet') !== false || strpos($userAgent, 'ipad') !== false) {
            return 'Tablet';
        }
        
        return 'Desktop';
    }

    /**
     * Detect browser from user agent
     */
    private function detectBrowser(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (strpos($userAgent, 'chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($userAgent, 'firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($userAgent, 'safari') !== false) {
            return 'Safari';
        } elseif (strpos($userAgent, 'edge') !== false) {
            return 'Edge';
        }
        
        return 'Unknown';
    }

    /**
     * Detect operating system from user agent
     */
    private function detectOperatingSystem(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (strpos($userAgent, 'windows') !== false) {
            return 'Windows';
        } elseif (strpos($userAgent, 'mac') !== false) {
            return 'macOS';
        } elseif (strpos($userAgent, 'linux') !== false) {
            return 'Linux';
        } elseif (strpos($userAgent, 'android') !== false) {
            return 'Android';
        } elseif (strpos($userAgent, 'ios') !== false) {
            return 'iOS';
        }
        
        return 'Unknown';
    }

    /**
     * Get formatted session duration
     */
    public function getFormattedDurationAttribute(): string
    {
        $duration = $this->getCurrentDuration();
        $hours = intval($duration / 60);
        $minutes = $duration % 60;

        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        
        return "{$minutes}m";
    }

    /**
     * Get formatted data usage
     */
    public function getFormattedDataUsageAttribute(): string
    {
        if ($this->data_used_mb >= 1024) {
            $gb = round($this->data_used_mb / 1024, 2);
            return $gb . ' GB';
        }

        return $this->data_used_mb . ' MB';
    }
}
