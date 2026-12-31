<?php

namespace App\Http\Middleware;

use App\Demo\DemoMode;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuardOperationalDemoAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! DemoMode::active()) {
            return $next($request);
        }

        $path = '/'.ltrim($request->getPathInfo(), '/');

        $blocked = [
            '/app/evidence/',
            '/app/reports/exports/',
        ];

        foreach ($blocked as $prefix) {
            if (str_starts_with($path, $prefix)) {
                abort(403, 'Operational records are unavailable while demo mode is active.');
            }
        }

        $livewire = $request->header('X-Livewire') || $request->is('livewire/*');

        if ($livewire) {
            $payload = json_encode($request->all()) ?: '';
            $operational = [
                'App\\Filament\\Tenant\\Resources\\',
                'App\\\\Filament\\\\Tenant\\\\Resources\\\\',
            ];

            foreach ($operational as $needle) {
                if (str_contains($payload, $needle) || str_contains($payload, 'Filament\\Tenant\\Resources')) {
                    abort(403, 'Operational records are unavailable while demo mode is active.');
                }
            }
        }

        return $next($request);
    }
}
