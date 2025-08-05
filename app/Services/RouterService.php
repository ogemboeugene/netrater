<?php

namespace App\Services;

use App\Models\Router;
use App\Models\Session;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Router Service for NetRator WiFi Billing System
 * 
 * Handles router API communications, session management,
 * and multi-vendor router support.
 */
class RouterService
{
    /**
     * Test router connectivity
     */
    public function testConnection(Router $router): bool
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->testMikroTikConnection($router);
                case Router::TYPE_UBIQUITI:
                    return $this->testUbiquitiConnection($router);
                default:
                    return false;
            }
        } catch (Exception $e) {
            Log::error('Router connection test failed', [
                'router_id' => $router->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Add user to router hotspot
     */
    public function addHotspotUser(Router $router, User $user, Session $session): bool
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->addMikroTikHotspotUser($router, $user, $session);
                case Router::TYPE_UBIQUITI:
                    return $this->addUbiquitiHotspotUser($router, $user, $session);
                default:
                    return false;
            }
        } catch (Exception $e) {
            Log::error('Failed to add hotspot user', [
                'router_id' => $router->id,
                'user_id' => $user->id,
                'session_id' => $session->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Remove user from router hotspot
     */
    public function removeHotspotUser(Router $router, Session $session): bool
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->removeMikroTikHotspotUser($router, $session);
                case Router::TYPE_UBIQUITI:
                    return $this->removeUbiquitiHotspotUser($router, $session);
                default:
                    return false;
            }
        } catch (Exception $e) {
            Log::error('Failed to remove hotspot user', [
                'router_id' => $router->id,
                'session_id' => $session->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Update user limits on router
     */
    public function updateUserLimits(Router $router, Session $session): bool
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->updateMikroTikUserLimits($router, $session);
                case Router::TYPE_UBIQUITI:
                    return $this->updateUbiquitiUserLimits($router, $session);
                default:
                    return false;
            }
        } catch (Exception $e) {
            Log::error('Failed to update user limits', [
                'router_id' => $router->id,
                'session_id' => $session->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get active sessions from router
     */
    public function getActiveSessions(Router $router): array
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->getMikroTikActiveSessions($router);
                case Router::TYPE_UBIQUITI:
                    return $this->getUbiquitiActiveSessions($router);
                default:
                    return [];
            }
        } catch (Exception $e) {
            Log::error('Failed to get active sessions', [
                'router_id' => $router->id,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Disconnect user session on router
     */
    public function disconnectSession(Router $router, Session $session): bool
    {
        try {
            switch ($router->type) {
                case Router::TYPE_MIKROTIK:
                    return $this->disconnectMikroTikSession($router, $session);
                case Router::TYPE_UBIQUITI:
                    return $this->disconnectUbiquitiSession($router, $session);
                default:
                    return false;
            }
        } catch (Exception $e) {
            Log::error('Failed to disconnect session', [
                'router_id' => $router->id,
                'session_id' => $session->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Test MikroTik router connection
     */
    private function testMikroTikConnection(Router $router): bool
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return false;
        }

        // Test with a simple command
        $result = $connection->comm('/system/identity/print');
        return is_array($result) && !empty($result);
    }

    /**
     * Get MikroTik API connection
     */
    private function getMikroTikConnection(Router $router)
    {
        require_once app_path('Services/RouterOS/routeros_api.class.php');
        
        $API = new \RouterosAPI();
        $API->timeout = config('router.api_timeout', 30);
        
        if (!$API->connect($router->ip_address, $router->username, $router->password, $router->api_port)) {
            return null;
        }
        
        return $API;
    }

    /**
     * Add user to MikroTik hotspot
     */
    private function addMikroTikHotspotUser(Router $router, User $user, Session $session): bool
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return false;
        }

        $plan = $session->plan;
        $config = $router->getMergedConfiguration();
        
        // Prepare user data
        $userData = [
            'name' => $session->id,
            'password' => $session->id,
            'profile' => $this->createMikroTikProfile($connection, $plan, $config),
            'comment' => "NetRator User: {$user->name} ({$user->email})",
        ];

        // Add time limit if plan has duration
        if ($plan->duration_minutes) {
            $userData['limit-uptime'] = $this->formatMikroTikTime($plan->duration_minutes * 60);
        }

        // Add data limit if plan has data limit
        if ($plan->data_limit_mb) {
            $userData['limit-bytes-total'] = $plan->data_limit_mb * 1024 * 1024;
        }

        $connection->comm('/ip/hotspot/user/add', $userData);
        $connection->disconnect();
        
        return true;
    }

    /**
     * Create or get MikroTik user profile
     */
    private function createMikroTikProfile($connection, $plan, array $config): string
    {
        $profileName = "netrater-{$plan->id}";
        
        // Check if profile exists
        $existing = $connection->comm('/ip/hotspot/user/profile/print', ['?name' => $profileName]);
        
        if (!empty($existing)) {
            return $profileName;
        }

        // Create new profile
        $profileData = [
            'name' => $profileName,
            'rate-limit' => $plan->bandwidth_limit_kbps ? "{$plan->bandwidth_limit_kbps}k/{$plan->bandwidth_limit_kbps}k" : '',
            'session-timeout' => $plan->duration_minutes ? $this->formatMikroTikTime($plan->duration_minutes * 60) : '00:00:00',
        ];

        $connection->comm('/ip/hotspot/user/profile/add', $profileData);
        
        return $profileName;
    }

    /**
     * Format time for MikroTik (HH:MM:SS)
     */
    private function formatMikroTikTime(int $seconds): string
    {
        $hours = intval($seconds / 3600);
        $minutes = intval(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
        
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Remove user from MikroTik hotspot
     */
    private function removeMikroTikHotspotUser(Router $router, Session $session): bool
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return false;
        }

        // Find and remove user
        $users = $connection->comm('/ip/hotspot/user/print', ['?name' => $session->id]);
        
        if (!empty($users)) {
            foreach ($users as $user) {
                $connection->comm('/ip/hotspot/user/remove', ['.id' => $user['.id']]);
            }
        }

        // Also remove from active sessions
        $activeSessions = $connection->comm('/ip/hotspot/active/print', ['?user' => $session->id]);
        
        if (!empty($activeSessions)) {
            foreach ($activeSessions as $activeSession) {
                $connection->comm('/ip/hotspot/active/remove', ['.id' => $activeSession['.id']]);
            }
        }

        $connection->disconnect();
        
        return true;
    }

    /**
     * Update MikroTik user limits
     */
    private function updateMikroTikUserLimits(Router $router, Session $session): bool
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return false;
        }

        $plan = $session->plan;
        
        // Find user
        $users = $connection->comm('/ip/hotspot/user/print', ['?name' => $session->id]);
        
        if (empty($users)) {
            $connection->disconnect();
            return false;
        }

        $user = $users[0];
        $updateData = ['.id' => $user['.id']];

        // Update time limit
        if ($plan->duration_minutes) {
            $remainingTime = $plan->calculateRemainingTime($session->getCurrentDuration());
            $updateData['limit-uptime'] = $this->formatMikroTikTime($remainingTime * 60);
        }

        // Update data limit
        if ($plan->data_limit_mb) {
            $remainingData = $plan->calculateRemainingData($session->data_used_mb);
            $updateData['limit-bytes-total'] = $remainingData * 1024 * 1024;
        }

        $connection->comm('/ip/hotspot/user/set', $updateData);
        $connection->disconnect();
        
        return true;
    }

    /**
     * Get active sessions from MikroTik
     */
    private function getMikroTikActiveSessions(Router $router): array
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return [];
        }

        $activeSessions = $connection->comm('/ip/hotspot/active/print');
        $connection->disconnect();
        
        return $activeSessions ?: [];
    }

    /**
     * Disconnect session on MikroTik
     */
    private function disconnectMikroTikSession(Router $router, Session $session): bool
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return false;
        }

        $activeSessions = $connection->comm('/ip/hotspot/active/print', ['?user' => $session->id]);
        
        if (!empty($activeSessions)) {
            foreach ($activeSessions as $activeSession) {
                $connection->comm('/ip/hotspot/active/remove', ['.id' => $activeSession['.id']]);
            }
        }

        $connection->disconnect();
        
        return true;
    }

    /**
     * Test Ubiquiti controller connection
     */
    private function testUbiquitiConnection(Router $router): bool
    {
        // Implementation for Ubiquiti UniFi controller
        // This would use the UniFi API to test connectivity
        return false; // Placeholder - implement based on UniFi API
    }

    /**
     * Add user to Ubiquiti hotspot
     */
    private function addUbiquitiHotspotUser(Router $router, User $user, Session $session): bool
    {
        // Implementation for Ubiquiti UniFi controller
        return false; // Placeholder - implement based on UniFi API
    }

    /**
     * Remove user from Ubiquiti hotspot
     */
    private function removeUbiquitiHotspotUser(Router $router, Session $session): bool
    {
        // Implementation for Ubiquiti UniFi controller
        return false; // Placeholder - implement based on UniFi API
    }

    /**
     * Update Ubiquiti user limits
     */
    private function updateUbiquitiUserLimits(Router $router, Session $session): bool
    {
        // Implementation for Ubiquiti UniFi controller
        return false; // Placeholder - implement based on UniFi API
    }

    /**
     * Get active sessions from Ubiquiti
     */
    private function getUbiquitiActiveSessions(Router $router): array
    {
        // Implementation for Ubiquiti UniFi controller
        return []; // Placeholder - implement based on UniFi API
    }

    /**
     * Disconnect session on Ubiquiti
     */
    private function disconnectUbiquitiSession(Router $router, Session $session): bool
    {
        // Implementation for Ubiquiti UniFi controller
        return false; // Placeholder - implement based on UniFi API
    }

    /**
     * Monitor router health
     */
    public function monitorRouterHealth(Router $router): array
    {
        $health = [
            'online' => false,
            'cpu_usage' => 0,
            'memory_usage' => 0,
            'active_sessions' => 0,
            'uptime' => 0,
        ];

        try {
            if ($this->testConnection($router)) {
                $router->updateLastSeen();
                $health['online'] = true;
                $health['active_sessions'] = $router->getActiveSessionsCount();
                
                // Get additional health metrics based on router type
                if ($router->isMikroTik()) {
                    $health = array_merge($health, $this->getMikroTikHealthMetrics($router));
                }
            }
        } catch (Exception $e) {
            Log::error('Router health monitoring failed', [
                'router_id' => $router->id,
                'error' => $e->getMessage()
            ]);
        }

        return $health;
    }

    /**
     * Get MikroTik health metrics
     */
    private function getMikroTikHealthMetrics(Router $router): array
    {
        $connection = $this->getMikroTikConnection($router);
        if (!$connection) {
            return [];
        }

        $metrics = [];
        
        try {
            // Get system resources
            $resources = $connection->comm('/system/resource/print');
            if (!empty($resources)) {
                $resource = $resources[0];
                $metrics['cpu_usage'] = (int) str_replace('%', '', $resource['cpu-load'] ?? '0');
                $metrics['memory_usage'] = $this->calculateMemoryUsage($resource);
                $metrics['uptime'] = $resource['uptime'] ?? '0';
            }
        } catch (Exception $e) {
            Log::warning('Failed to get MikroTik health metrics', [
                'router_id' => $router->id,
                'error' => $e->getMessage()
            ]);
        }

        $connection->disconnect();
        
        return $metrics;
    }

    /**
     * Calculate memory usage percentage
     */
    private function calculateMemoryUsage(array $resource): int
    {
        $totalMemory = $this->parseMemoryValue($resource['total-memory'] ?? '0');
        $freeMemory = $this->parseMemoryValue($resource['free-memory'] ?? '0');
        
        if ($totalMemory === 0) {
            return 0;
        }
        
        $usedMemory = $totalMemory - $freeMemory;
        return (int) (($usedMemory / $totalMemory) * 100);
    }

    /**
     * Parse memory value from MikroTik format
     */
    private function parseMemoryValue(string $memory): int
    {
        $memory = strtolower(trim($memory));
        $value = (float) $memory;
        
        if (strpos($memory, 'kib') !== false) {
            return (int) ($value * 1024);
        } elseif (strpos($memory, 'mib') !== false) {
            return (int) ($value * 1024 * 1024);
        } elseif (strpos($memory, 'gib') !== false) {
            return (int) ($value * 1024 * 1024 * 1024);
        }
        
        return (int) $value;
    }
}
