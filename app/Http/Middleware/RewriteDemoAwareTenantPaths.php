<?php

namespace App\Http\Middleware;

use App\Demo\DemoMode;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RewriteDemoAwareTenantPaths
{
    /**
     * Familiar operational prefixes that demo pages replace for bank-2.
     *
     * @var list<string>
     */
    private array $prefixes = [
        'events',
        'vendors',
        'vendor-categories',
        'evidence-artifacts',
        'reports',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! DemoMode::enabled() || ! DemoMode::hostLooksLikeDemoTenant($request->getHost())) {
            return $next($request);
        }

        $path = '/'.ltrim($request->getPathInfo(), '/');

        if (! str_starts_with($path, '/app/')) {
            return $next($request);
        }

        $relative = substr($path, strlen('/app/'));

        if ($relative === '' || str_starts_with($relative, 'demo/') || str_starts_with($relative, 'demo-files/')) {
            return $next($request);
        }

        foreach ($this->prefixes as $prefix) {
            if ($relative === $prefix || str_starts_with($relative, $prefix.'/')) {
                $rewritten = '/app/demo/'.$relative;
                $this->rewrite($request, $rewritten);

                break;
            }
        }

        return $next($request);
    }

    private function rewrite(Request $request, string $path): void
    {
        $query = $request->getQueryString();
        $uri = $path.($query ? '?'.$query : '');

        $request->server->set('REQUEST_URI', $uri);
        $request->initialize(
            $request->query->all(),
            $request->request->all(),
            $request->attributes->all(),
            $request->cookies->all(),
            $request->files->all(),
            $request->server->all(),
            $request->getContent()
        );
    }
}
