<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class DataEncryption
{
    /**
     * Handle an incoming request and decrypt/encrypt data as needed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Decrypt incoming encrypted data
        $this->decryptRequestData($request);

        $response = $next($request);

        // Encrypt outgoing sensitive data
        $this->encryptResponseData($response);

        return $response;
    }

    /**
     * Decrypt request data if needed.
     */
    private function decryptRequestData(Request $request): void
    {
        // Only process for API requests with encrypted payloads
        if (!$request->is('api/*') || !$request->hasHeader('X-Encrypted-Payload')) {
            return;
        }

        try {
            $encryptedData = $request->getContent();
            $decryptedData = decrypt($encryptedData);
            
            // Replace request data with decrypted data
            $request->replace(json_decode($decryptedData, true));
            
            Log::info('Request data decrypted successfully', [
                'route' => $request->route()?->getName(),
                'user_id' => auth()->id(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to decrypt request data', [
                'error' => $e->getMessage(),
                'route' => $request->route()?->getName(),
                'user_id' => auth()->id(),
            ]);
            
            abort(400, 'Invalid encrypted payload');
        }
    }

    /**
     * Encrypt response data if needed.
     */
    private function encryptResponseData(Response $response): void
    {
        // Only encrypt API responses when requested
        $request = request();
        
        if (!$request->is('api/*') || !$request->hasHeader('X-Request-Encryption')) {
            return;
        }

        try {
            $content = $response->getContent();
            $encryptedContent = encrypt($content);
            
            $response->setContent($encryptedContent);
            $response->headers->set('X-Encrypted-Response', 'true');
            $response->headers->set('Content-Type', 'application/octet-stream');
            
            Log::info('Response data encrypted successfully', [
                'route' => $request->route()?->getName(),
                'user_id' => auth()->id(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to encrypt response data', [
                'error' => $e->getMessage(),
                'route' => $request->route()?->getName(),
                'user_id' => auth()->id(),
            ]);
        }
    }
}
