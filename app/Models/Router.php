<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Encrypted;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

/**
 * Router Model for NetRator WiFi Billing System
 * 
 * Manages router configurations with encrypted credentials,
 * health monitoring, and multi-vendor support.
 */
class Router extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    /**
     * Router type constants
     */
    const TYPE_MIKROTIK = 'mikrotik';
    const TYPE_UBIQUITI = 'ubiquiti';
    const TYPE_OTHER = 'other';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'type',
        'ip_address',
        'api_port',
        'username',
        'password',
        'location',
        'is_active',
        'last_seen_at',
        'configuration',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'username',
        'password',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'username' => Encrypted::class,
        'password' => Encrypted::class,
        'is_active' => 'boolean',
        'last_seen_at' => 'datetime',
        'configuration' => 'array',
        'api_port' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'ip_address', 'is_active', 'location'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the router's sessions
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    /**
     * Scope: Get only active routers
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get routers by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Get routers by location
     */
    public function scopeInLocation($query, string $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Check if router is MikroTik
     */
    public function isMikroTik(): bool
    {
        return $this->type === self::TYPE_MIKROTIK;
    }

    /**
     * Check if router is Ubiquiti
     */
    public function isUbiquiti(): bool
    {
        return $this->type === self::TYPE_UBIQUITI;
    }

    /**
     * Check if router is online (seen within last 5 minutes)
     */
    public function isOnline(): bool
    {
        if (!$this->last_seen_at) {
            return false;
        }

        return $this->last_seen_at->diffInMinutes(now()) <= 5;
    }

    /**
     * Update last seen timestamp
     */
    public function updateLastSeen(): bool
    {
        return $this->update(['last_seen_at' => now()]);
    }

    /**
     * Get router's active sessions count
     */
    public function getActiveSessionsCount(): int
    {
        return $this->sessions()->where('status', Session::STATUS_ACTIVE)->count();
    }

    /**
     * Get router's total data usage today
     */
    public function getTodayDataUsage(): int
    {
        return $this->sessions()
            ->whereDate('started_at', today())
            ->sum('data_used_mb');
    }

    /**
     * Get router's connection details for API
     */
    public function getConnectionDetails(): array
    {
        return [
            'ip_address' => $this->ip_address,
            'port' => $this->api_port,
            'username' => $this->username,
            'password' => $this->password,
            'type' => $this->type,
        ];
    }

    /**
     * Test router connectivity
     */
    public function testConnection(): bool
    {
        // This would integrate with the RouterService
        return app('router.service')->testConnection($this);
    }

    /**
     * Get default configuration based on router type
     */
    public function getDefaultConfiguration(): array
    {
        switch ($this->type) {
            case self::TYPE_MIKROTIK:
                return [
                    'hotspot_interface' => 'wlan1',
                    'address_pool' => '192.168.1.100-192.168.1.200',
                    'dns_servers' => ['8.8.8.8', '8.8.4.4'],
                    'gateway' => '192.168.1.1',
                    'netmask' => '255.255.255.0',
                ];
            case self::TYPE_UBIQUITI:
                return [
                    'site_id' => 'default',
                    'wlan_group' => 'default',
                    'user_group' => 'default',
                ];
            default:
                return [];
        }
    }

    /**
     * Merge configuration with defaults
     */
    public function getMergedConfiguration(): array
    {
        return array_merge($this->getDefaultConfiguration(), $this->configuration ?? []);
    }

    /**
     * Update router configuration
     */
    public function updateConfiguration(array $config): bool
    {
        return $this->update(['configuration' => $config]);
    }

    /**
     * Get router status indicator
     */
    public function getStatusIndicator(): array
    {
        if (!$this->is_active) {
            return [
                'status' => 'inactive',
                'color' => 'gray',
                'text' => 'Inactive',
            ];
        }

        if ($this->isOnline()) {
            return [
                'status' => 'online',
                'color' => 'green',
                'text' => 'Online',
            ];
        }

        return [
            'status' => 'offline',
            'color' => 'red',
            'text' => 'Offline',
        ];
    }

    /**
     * Get formatted last seen time
     */
    public function getFormattedLastSeenAttribute(): string
    {
        if (!$this->last_seen_at) {
            return 'Never';
        }

        return $this->last_seen_at->diffForHumans();
    }

    /**
     * Enable router
     */
    public function enable(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Disable router
     */
    public function disable(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Get router utilization percentage
     */
    public function getUtilizationPercentage(): float
    {
        $maxConcurrentUsers = $this->configuration['max_concurrent_users'] ?? 100;
        $activeUsers = $this->getActiveSessionsCount();
        
        return $maxConcurrentUsers > 0 ? min(100, ($activeUsers / $maxConcurrentUsers) * 100) : 0;
    }
}
