<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

/**
 * Subscription Model for NetRator WiFi Billing System
 * 
 * Manages recurring subscriptions with Laravel Cashier integration,
 * auto-renewal, and comprehensive billing management.
 */
class Subscription extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * Subscription status constants
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED = 'expired';
    const STATUS_PAUSED = 'paused';
    const STATUS_PAST_DUE = 'past_due';

    /**
     * Billing cycle constants
     */
    const CYCLE_MONTHLY = 'monthly';
    const CYCLE_YEARLY = 'yearly';
    const CYCLE_WEEKLY = 'weekly';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'plan_id',
        'stripe_subscription_id',
        'status',
        'billing_cycle',
        'current_period_start',
        'current_period_end',
        'trial_ends_at',
        'cancelled_at',
        'auto_renew',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end' => 'datetime',
        'trial_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'auto_renew' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'billing_cycle', 'auto_renew', 'cancelled_at'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the subscription's user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscription's plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the subscription's payments
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope: Get only active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope: Get subscriptions by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Get subscriptions ending soon (within 7 days)
     */
    public function scopeEndingSoon($query)
    {
        return $query->where('current_period_end', '<=', now()->addDays(7))
            ->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if subscription is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if subscription is expired
     */
    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED || 
               ($this->current_period_end && $this->current_period_end->isPast());
    }

    /**
     * Check if subscription is in trial period
     */
    public function isInTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    /**
     * Check if subscription is past due
     */
    public function isPastDue(): bool
    {
        return $this->status === self::STATUS_PAST_DUE;
    }

    /**
     * Get days remaining in current period
     */
    public function getDaysRemaining(): int
    {
        if (!$this->current_period_end) {
            return 0;
        }

        return max(0, now()->diffInDays($this->current_period_end, false));
    }

    /**
     * Get trial days remaining
     */
    public function getTrialDaysRemaining(): int
    {
        if (!$this->isInTrial()) {
            return 0;
        }

        return max(0, now()->diffInDays($this->trial_ends_at, false));
    }

    /**
     * Cancel subscription
     */
    public function cancel(bool $immediately = false): bool
    {
        $data = [
            'status' => self::STATUS_CANCELLED,
            'cancelled_at' => now(),
            'auto_renew' => false,
        ];

        if ($immediately) {
            $data['current_period_end'] = now();
        }

        return $this->update($data);
    }

    /**
     * Resume subscription
     */
    public function resume(): bool
    {
        return $this->update([
            'status' => self::STATUS_ACTIVE,
            'cancelled_at' => null,
            'auto_renew' => true,
        ]);
    }

    /**
     * Pause subscription
     */
    public function pause(): bool
    {
        return $this->update([
            'status' => self::STATUS_PAUSED,
            'auto_renew' => false,
        ]);
    }

    /**
     * Mark as expired
     */
    public function markAsExpired(): bool
    {
        return $this->update([
            'status' => self::STATUS_EXPIRED,
            'auto_renew' => false,
        ]);
    }

    /**
     * Mark as past due
     */
    public function markAsPastDue(): bool
    {
        return $this->update(['status' => self::STATUS_PAST_DUE]);
    }

    /**
     * Renew subscription for next period
     */
    public function renew(): bool
    {
        $nextPeriodStart = $this->current_period_end ?? now();
        $nextPeriodEnd = $this->calculateNextPeriodEnd($nextPeriodStart);

        return $this->update([
            'status' => self::STATUS_ACTIVE,
            'current_period_start' => $nextPeriodStart,
            'current_period_end' => $nextPeriodEnd,
        ]);
    }

    /**
     * Calculate next period end date
     */
    private function calculateNextPeriodEnd(\Carbon\Carbon $startDate): \Carbon\Carbon
    {
        return match ($this->billing_cycle) {
            self::CYCLE_WEEKLY => $startDate->copy()->addWeek(),
            self::CYCLE_MONTHLY => $startDate->copy()->addMonth(),
            self::CYCLE_YEARLY => $startDate->copy()->addYear(),
            default => $startDate->copy()->addMonth(),
        };
    }

    /**
     * Get next billing date
     */
    public function getNextBillingDate(): ?\Carbon\Carbon
    {
        if (!$this->isActive() || !$this->auto_renew) {
            return null;
        }

        return $this->current_period_end;
    }

    /**
     * Get subscription progress percentage
     */
    public function getProgressPercentage(): float
    {
        if (!$this->current_period_start || !$this->current_period_end) {
            return 0;
        }

        $totalDays = $this->current_period_start->diffInDays($this->current_period_end);
        $usedDays = $this->current_period_start->diffInDays(now());

        return $totalDays > 0 ? min(100, ($usedDays / $totalDays) * 100) : 0;
    }

    /**
     * Get formatted billing cycle
     */
    public function getFormattedBillingCycleAttribute(): string
    {
        return match ($this->billing_cycle) {
            self::CYCLE_WEEKLY => 'Weekly',
            self::CYCLE_MONTHLY => 'Monthly',
            self::CYCLE_YEARLY => 'Yearly',
            default => ucfirst($this->billing_cycle),
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'green',
            self::STATUS_CANCELLED => 'red',
            self::STATUS_EXPIRED => 'gray',
            self::STATUS_PAUSED => 'yellow',
            self::STATUS_PAST_DUE => 'orange',
            default => 'gray',
        };
    }

    /**
     * Create new subscription
     */
    public static function createSubscription(array $data): self
    {
        $startDate = now();
        $endDate = static::calculatePeriodEnd($startDate, $data['billing_cycle']);

        return static::create([
            'user_id' => $data['user_id'],
            'plan_id' => $data['plan_id'],
            'stripe_subscription_id' => $data['stripe_subscription_id'] ?? null,
            'status' => self::STATUS_ACTIVE,
            'billing_cycle' => $data['billing_cycle'],
            'current_period_start' => $startDate,
            'current_period_end' => $endDate,
            'trial_ends_at' => $data['trial_ends_at'] ?? null,
            'auto_renew' => $data['auto_renew'] ?? true,
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    /**
     * Calculate period end date
     */
    private static function calculatePeriodEnd(\Carbon\Carbon $startDate, string $cycle): \Carbon\Carbon
    {
        return match ($cycle) {
            self::CYCLE_WEEKLY => $startDate->copy()->addWeek(),
            self::CYCLE_MONTHLY => $startDate->copy()->addMonth(),
            self::CYCLE_YEARLY => $startDate->copy()->addYear(),
            default => $startDate->copy()->addMonth(),
        };
    }

    /**
     * Get subscription statistics
     */
    public static function getStatistics(): array
    {
        return [
            'total_subscriptions' => static::count(),
            'active_subscriptions' => static::active()->count(),
            'cancelled_subscriptions' => static::where('status', self::STATUS_CANCELLED)->count(),
            'expired_subscriptions' => static::where('status', self::STATUS_EXPIRED)->count(),
            'ending_soon' => static::endingSoon()->count(),
            'monthly_recurring_revenue' => static::calculateMRR(),
        ];
    }

    /**
     * Calculate Monthly Recurring Revenue (MRR)
     */
    public static function calculateMRR(): float
    {
        $mrr = 0;
        
        static::active()->with('plan')->get()->each(function ($subscription) use (&$mrr) {
            $monthlyValue = match ($subscription->billing_cycle) {
                self::CYCLE_WEEKLY => $subscription->plan->price * 4.33, // Average weeks per month
                self::CYCLE_MONTHLY => $subscription->plan->price,
                self::CYCLE_YEARLY => $subscription->plan->price / 12,
                default => $subscription->plan->price,
            };
            
            $mrr += $monthlyValue;
        });
        
        return $mrr;
    }
}
