<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sanitize input data to prevent XSS
        $this->sanitizeInput($request);

        $response = $next($request);

        // Add security headers
        $this->addSecurityHeaders($response);

        return $response;
    }

    /**
     * Sanitize input data to prevent XSS attacks
     */
    protected function sanitizeInput(Request $request): void
    {
        $input = $request->all();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                // Remove potentially dangerous HTML tags and scripts
                $value = strip_tags($value, '<p><br><strong><em><u><ol><ul><li>');
                
                // Remove javascript: and data: protocols
                $value = preg_replace('/javascript:/i', '', $value);
                $value = preg_replace('/data:/i', '', $value);
                
                // Remove on* event handlers
                $value = preg_replace('/on\w+\s*=/i', '', $value);
                
                // Trim whitespace
                $value = trim($value);
            }
        });

        $request->merge($input);
    }

    /**
     * Add security headers to response
     * Note: Most security headers are handled by SecurityHeadersMiddleware
     */
    protected function addSecurityHeaders(Response $response): void
    {
        // SecurityHeadersMiddleware handles all security headers
        // This method is kept for potential future security enhancements
    }
}
