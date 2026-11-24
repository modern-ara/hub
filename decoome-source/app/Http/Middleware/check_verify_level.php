<?php

namespace App\Http\Middleware;

use App\Helpers\Configs;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class check_verify_level
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!auth()->check()) {
            return $next($request);
        }

        if (auth()->user()->role == 'blocked') {
            abort('403');
        }

        $require_verify_level = Configs::get('ad_submit_required_verification_level', 'free');

        if ($require_verify_level == 'free') {
            return $next($request);
        }

        if (auth()->user()->is_admin() && !app()->isLocal()) {
            return $next($request);
        }

        if (Configs::get('Shahkar_module', 0)) {
            if ($require_verify_level == 'basicVerified' && in_array(auth()->user()->verify_level, ['fullyVerified', 'basicVerified'])) {
                return $next($request);
            } elseif ($require_verify_level == 'fullyVerified' && auth()->user()->verify_level == 'fullyVerified') {
                return $next($request);
            } else {
                return to_route('shahkar_service_verify', [
                    'backURL' => $request->path(),
                ]);
            }
        }

        return $next($request);
    }
}