<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

/**
 * Voucher Model for NetRator WiFi Billing System
 * 
 * Manages voucher codes with QR support, device limitations,
 * and comprehensive tracking capabilities.
 */
class Voucher extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'plan_id',
        'qr_code',
        'max_uses',
        'used_count',
        'max_devices',
        'expires_at',
        'is_active',
        'created_by',
        // Additional fields for voucher management
        'batch_name',
        'value',
        'validity_hours',
        'data_limit_mb',
        'speed_limit_kbps',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'max_uses' => 'integer',
        'used_count' => 'integer',
        'max_devices' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['code', 'used_count', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the voucher's plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the user who created the voucher
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the users who redeemed this voucher
     */
    public function redeemedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'voucher_redemptions')
            ->withPivot(['redeemed_at', 'device_mac', 'ip_address'])
            ->withTimestamps();
    }

    /**
     * Scope: Get only active vouchers
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get only expired vouchers
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    /**
     * Scope: Get only non-expired vouchers
     */
    public function scopeNotExpired($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope: Get vouchers by plan
     */
    public function scopeForPlan($query, string $planId)
    {
        return $query->where('plan_id', $planId);
    }

    /**
     * Check if voucher is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Check if voucher can be used
     */
    public function canBeUsed(): bool
    {
        return $this->is_active 
            && !$this->isExpired() 
            && $this->used_count < $this->max_uses;
    }

    /**
     * Check if voucher can be used by a specific device
     */
    public function canBeUsedByDevice(string $macAddress): bool
    {
        if (!$this->canBeUsed()) {
            return false;
        }

        // Check device limit
        $deviceCount = $this->redeemedBy()
            ->wherePivot('device_mac', $macAddress)
            ->count();

        return $deviceCount < $this->max_devices;
    }

    /**
     * Redeem voucher for a user
     */
    public function redeemFor(User $user, string $deviceMac, string $ipAddress): bool
    {
        if (!$this->canBeUsedByDevice($deviceMac)) {
            return false;
        }

        // Record redemption
        $this->redeemedBy()->attach($user->id, [
            'redeemed_at' => now(),
            'device_mac' => $deviceMac,
            'ip_address' => $ipAddress,
        ]);

        // Increment usage count
        $this->increment('used_count');

        return true;
    }

    /**
     * Generate QR code for voucher
     */
    public function generateQrCode(): string
    {
        $qrCode = new QrCode($this->code);
        $qrCode->setSize(200);
        $qrCode->setMargin(10);

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // Convert to base64 for storage
        $qrCodeData = 'data:image/png;base64,' . base64_encode($result->getString());
        
        $this->update(['qr_code' => $qrCodeData]);
        
        return $qrCodeData;
    }

    /**
     * Get voucher status
     */
    public function getStatus(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if ($this->isExpired()) {
            return 'expired';
        }

        if ($this->used_count >= $this->max_uses) {
            return 'exhausted';
        }

        return 'active';
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColor(): string
    {
        return match ($this->getStatus()) {
            'active' => 'green',
            'inactive' => 'gray',
            'expired' => 'red',
            'exhausted' => 'orange',
            default => 'gray',
        };
    }

    /**
     * Get remaining uses
     */
    public function getRemainingUses(): int
    {
        return max(0, $this->max_uses - $this->used_count);
    }

    /**
     * Get usage percentage
     */
    public function getUsagePercentage(): float
    {
        if ($this->max_uses === 0) {
            return 0;
        }

        return min(100, ($this->used_count / $this->max_uses) * 100);
    }

    /**
     * Activate voucher
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate voucher
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Generate unique voucher code
     */
    public static function generateCode(int $length = 8): string
    {
        do {
            $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, $length));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /**
     * Create voucher with auto-generated code
     */
    public static function createVoucher(array $data): self
    {
        $voucher = static::create([
            'code' => $data['code'] ?? static::generateCode(),
            'plan_id' => $data['plan_id'],
            'max_uses' => $data['max_uses'] ?? 1,
            'max_devices' => $data['max_devices'] ?? 1,
            'expires_at' => $data['expires_at'],
            'is_active' => $data['is_active'] ?? true,
            'created_by' => $data['created_by'],
        ]);

        // Generate QR code if requested
        if ($data['generate_qr'] ?? true) {
            $voucher->generateQrCode();
        }

        return $voucher;
    }

    /**
     * Bulk create vouchers
     */
    public static function bulkCreate(array $data, int $count): \Illuminate\Support\Collection
    {
        $vouchers = collect();

        for ($i = 0; $i < $count; $i++) {
            $voucherData = $data;
            $voucherData['code'] = static::generateCode();
            
            $voucher = static::createVoucher($voucherData);
            $vouchers->push($voucher);
        }

        return $vouchers;
    }

    /**
     * Find voucher by code
     */
    public static function findByCode(string $code): ?self
    {
        return static::where('code', strtoupper(trim($code)))->first();
    }

    /**
     * Get voucher statistics
     */
    public static function getStatistics(): array
    {
        return [
            'total_vouchers' => static::count(),
            'active_vouchers' => static::active()->notExpired()->count(),
            'expired_vouchers' => static::expired()->count(),
            'used_vouchers' => static::where('used_count', '>', 0)->count(),
            'unused_vouchers' => static::where('used_count', 0)->count(),
        ];
    }

    /**
     * Get formatted expiry date
     */
    public function getFormattedExpiryAttribute(): string
    {
        if (!$this->expires_at) {
            return 'Never';
        }

        return $this->expires_at->format('M j, Y g:i A');
    }
}
