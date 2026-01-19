<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get locale from session, URL parameter, or default
        $locale = $request->get('locale') ?? session('locale') ?? config('app.locale');
        
        // Validate locale is supported
        $availableLocales = array_keys(config('app.available_locales', ['ar' => 'العربية', 'en' => 'English']));
        
        if (!in_array($locale, $availableLocales)) {
            $locale = config('app.locale');
        }
        
        // Set application locale
        app()->setLocale($locale);
        
        // Store locale in session for persistence
        session(['locale' => $locale]);
        
        return $next($request);
    }
}
