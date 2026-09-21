<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Takes the storefront offline (maintenance mode) while keeping
 * the admin panel and the login screen reachable.
 */
class EnsureWebsiteIsUp
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $maintenance = Setting::get('maintenance_mode', config('settings.defaults.maintenance_mode'));
        } catch (\Throwable $e) {
            $maintenance = config('settings.defaults.maintenance_mode');
        }

        if ($maintenance !== '1') {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName() ?? '';

        $allowed = [
            'login',
            'logout',
            'admin.',
            'password.',
            'verification.',
        ];

        foreach ($allowed as $prefix) {
            if (str_starts_with($routeName, $prefix)) {
                return $next($request);
            }
        }

        if ($request->path() === 'up') {
            return $next($request);
        }

        abort(503);
    }
}
