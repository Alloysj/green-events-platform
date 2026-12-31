<?php

namespace App\Http\Middleware;

use App\Demo\DemoMode;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockOperationalDownloadsInDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = '/'.ltrim($request->getPathInfo(), '/');
        $blocked = str_starts_with($path, '/app/evidence/') || str_starts_with($path, '/app/reports/exports/');

        if ($blocked && DemoMode::enabled() && DemoMode::hostLooksLikeDemoTenant($request->getHost())) {
            abort(403, 'Operational records are unavailable while demo mode is active.');
        }

        return $next($request);
    }
}
