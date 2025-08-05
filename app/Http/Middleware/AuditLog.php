<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class AuditLog
{
    /**
     * Handle an incoming request and log security-relevant actions.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        
        // Log request start for sensitive endpoints
        if ($this->shouldLog($request)) {
            $this->logRequest($request);
        }

        $response = $next($request);

        // Log response for auditing
        if ($this->shouldLog($request)) {
            $this->logResponse($request, $response, $startTime);
        }

        return $response;
    }

    /**
     * Determine if the request should be logged.
     */
    private function shouldLog(Request $request): bool
    {
        $sensitiveRoutes = [
            'login',
            'register',
            'logout',
            'password',
            'admin',
            'api/v1/admin',
            'plans/purchase',
            'payments',
            'sessions/start',
            'sessions/terminate',
        ];

        $path = $request->path();
        
        foreach ($sensitiveRoutes as $route) {
            if (str_contains($path, $route)) {
                return true;
            }
        }

        // Log all POST, PUT, DELETE requests
        return in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH']);
    }

    /**
     * Log the incoming request.
     */
    private function logRequest(Request $request): void
    {
        $logData = [
            'timestamp' => now()->toISOString(),
            'session_id' => session()->getId(),
            'request_id' => uniqid('req_'),
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'route' => $request->route()?->getName(),
            'headers' => $this->sanitizeHeaders($request->headers->all()),
            'payload_size' => strlen($request->getContent()),
        ];

        // Don't log sensitive data
        if (!$this->containsSensitiveData($request)) {
            $logData['payload'] = $request->except(['password', 'password_confirmation', '_token']);
        }

        Log::channel('audit')->info('Request received', $logData);
    }

    /**
     * Log the response.
     */
    private function logResponse(Request $request, Response $response, float $startTime): void
    {
        $duration = round((microtime(true) - $startTime) * 1000, 2);

        $logData = [
            'timestamp' => now()->toISOString(),
            'session_id' => session()->getId(),
            'user_id' => auth()->id(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status_code' => $response->getStatusCode(),
            'response_time_ms' => $duration,
            'response_size' => strlen($response->getContent()),
        ];

        // Log different levels based on status code
        if ($response->getStatusCode() >= 500) {
            Log::channel('audit')->error('Server error response', $logData);
        } elseif ($response->getStatusCode() >= 400) {
            Log::channel('audit')->warning('Client error response', $logData);
        } else {
            Log::channel('audit')->info('Response sent', $logData);
        }

        // Log authentication failures specifically
        if ($response->getStatusCode() === 401 || $response->getStatusCode() === 403) {
            $this->logSecurityEvent($request, 'authentication_failure', [
                'status_code' => $response->getStatusCode(),
                'attempted_url' => $request->fullUrl(),
            ]);
        }
    }

    /**
     * Log security events.
     */
    private function logSecurityEvent(Request $request, string $event, array $additional = []): void
    {
        $logData = array_merge([
            'event_type' => $event,
            'timestamp' => now()->toISOString(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'session_id' => session()->getId(),
            'user_id' => auth()->id(),
        ], $additional);

        Log::channel('security')->warning("Security event: {$event}", $logData);

        // Implement rate limiting for suspicious activity
        $key = "security_events:{$request->ip()}:{$event}";
        $maxAttempts = 5;
        $decayMinutes = 15;

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            Log::channel('security')->critical("Multiple security events detected", [
                'ip_address' => $request->ip(),
                'event_type' => $event,
                'attempts' => RateLimiter::attempts($key),
            ]);
        }

        RateLimiter::hit($key, $decayMinutes * 60);
    }

    /**
     * Sanitize headers for logging.
     */
    private function sanitizeHeaders(array $headers): array
    {
        $sensitiveHeaders = ['authorization', 'cookie', 'x-api-key', 'x-auth-token'];
        
        foreach ($sensitiveHeaders as $header) {
            if (isset($headers[$header])) {
                $headers[$header] = ['[REDACTED]'];
            }
        }

        return $headers;
    }

    /**
     * Check if request contains sensitive data.
     */
    private function containsSensitiveData(Request $request): bool
    {
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'api_key', 'secret'];
        
        foreach ($sensitiveFields as $field) {
            if ($request->has($field)) {
                return true;
            }
        }

        return false;
    }
}
