<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class authenticated
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            return $next($request);
        } else {
            // Get current path with query parameters
            $currentPath = $request->path();
            if ($request->query()) {
                $currentPath .= '?' . http_build_query($request->query());
            }

            // Sanitize redirect URL to prevent open redirect vulnerability
            $sanitizedPath = \App\Helpers\Tools::sanitizeRedirectUrl($currentPath);
            if (!$sanitizedPath) {
                // If sanitization fails, use default path
                $sanitizedPath = 'dashboard';
            }

            // Store the original path (not the full route) so we can redirect back after login
            $request->session()->put('redirect', $sanitizedPath);
            $request->session()->put('backURL', $sanitizedPath);
            return redirect(route('login', ['backURL' => $sanitizedPath]));
        }
    }
}
