<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(\App\Http\Middleware\RewriteDemoAwareTenantPaths::class);
        $middleware->prepend(\App\Http\Middleware\BlockOperationalDownloadsInDemo::class);
        $middleware->redirectGuestsTo(fn () => '/app/login');

        // Tenant routes authenticate against the tenant database, so tenancy
        // must initialize before Laravel reorders Authenticate ahead of it.
        $middleware->prependToPriorityList(
            before: \Illuminate\Cookie\Middleware\EncryptCookies::class,
            prepend: \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
        );
        $middleware->prependToPriorityList(
            before: \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
            prepend: \Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain::class,
        );
        $middleware->prependToPriorityList(
            before: \Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain::class,
            prepend: \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
