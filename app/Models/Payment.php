<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

/**
 * Payment Model for NetRator WiFi Billing System
 * 
 * Manages payment transactions across multiple gateways
 * with comprehensive logging and reconciliation features.
 */
class Payment extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * Payment status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_REFUNDED = 'refunded';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Payment gateway constants
     */
    const GATEWAY_STRIPE = 'stripe';
    const GATEWAY_PAYPAL = 'paypal';
    const GATEWAY_FLUTTERWAVE = 'flutterwave';
    const GATEWAY_MPESA = 'mpesa';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'plan_id',
        'subscription_id',
        'amount',
        'currency',
        'gateway',
        'gateway_transaction_id',
        'status',
        'metadata',
        'processed_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'amount', 'gateway', 'gateway_transaction_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the payment's user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the payment's plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the payment's subscription
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Scope: Get payments by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Get payments by gateway
     */
    public function scopeByGateway($query, string $gateway)
    {
        return $query->where('gateway', $gateway);
    }

    /**
     * Scope: Get successful payments
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope: Get failed payments
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if payment is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if payment is failed
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Check if payment is refunded
     */
    public function isRefunded(): bool
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    /**
     * Mark payment as completed
     */
    public function markAsCompleted(string $transactionId = null): bool
    {
        return $this->update([
            'status' => self::STATUS_COMPLETED,
            'gateway_transaction_id' => $transactionId ?? $this->gateway_transaction_id,
            'processed_at' => now(),
        ]);
    }

    /**
     * Mark payment as failed
     */
    public function markAsFailed(string $reason = null): bool
    {
        $metadata = $this->metadata ?? [];
        if ($reason) {
            $metadata['failure_reason'] = $reason;
        }

        return $this->update([
            'status' => self::STATUS_FAILED,
            'metadata' => $metadata,
            'processed_at' => now(),
        ]);
    }

    /**
     * Mark payment as refunded
     */
    public function markAsRefunded(string $refundId = null, float $refundAmount = null): bool
    {
        $metadata = $this->metadata ?? [];
        $metadata['refund_id'] = $refundId;
        $metadata['refund_amount'] = $refundAmount ?? $this->amount;
        $metadata['refunded_at'] = now()->toISOString();

        return $this->update([
            'status' => self::STATUS_REFUNDED,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    /**
     * Get payment gateway display name
     */
    public function getGatewayDisplayNameAttribute(): string
    {
        return match ($this->gateway) {
            self::GATEWAY_STRIPE => 'Stripe',
            self::GATEWAY_PAYPAL => 'PayPal',
            self::GATEWAY_FLUTTERWAVE => 'Flutterwave',
            self::GATEWAY_MPESA => 'M-Pesa',
            default => ucfirst($this->gateway),
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'yellow',
            self::STATUS_COMPLETED => 'green',
            self::STATUS_FAILED => 'red',
            self::STATUS_REFUNDED => 'orange',
            self::STATUS_CANCELLED => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get receipt data for PDF generation
     */
    public function getReceiptData(): array
    {
        return [
            'payment_id' => $this->id,
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'plan_name' => $this->plan?->name,
            'amount' => $this->formatted_amount,
            'gateway' => $this->gateway_display_name,
            'transaction_id' => $this->gateway_transaction_id,
            'status' => $this->status,
            'processed_at' => $this->processed_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Create payment record
     */
    public static function createPayment(array $data): self
    {
        return static::create([
            'user_id' => $data['user_id'],
            'plan_id' => $data['plan_id'] ?? null,
            'subscription_id' => $data['subscription_id'] ?? null,
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? config('app.default_currency', 'USD'),
            'gateway' => $data['gateway'],
            'status' => self::STATUS_PENDING,
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    /**
     * Get total revenue for a period
     */
    public static function getTotalRevenue(\Carbon\Carbon $startDate = null, \Carbon\Carbon $endDate = null): float
    {
        $query = static::successful();
        
        if ($startDate) {
            $query->where('processed_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('processed_at', '<=', $endDate);
        }
        
        return $query->sum('amount');
    }

    /**
     * Get payment statistics
     */
    public static function getStatistics(): array
    {
        return [
            'total_payments' => static::count(),
            'completed_payments' => static::successful()->count(),
            'failed_payments' => static::failed()->count(),
            'total_revenue' => static::getTotalRevenue(),
            'revenue_today' => static::getTotalRevenue(today(), today()->endOfDay()),
            'revenue_this_month' => static::getTotalRevenue(now()->startOfMonth(), now()->endOfMonth()),
        ];
    }
}
