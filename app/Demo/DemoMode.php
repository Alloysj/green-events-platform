<?php

namespace App\Demo;

class DemoMode
{
    public static function enabled(): bool
    {
        return (bool) config('demo.enabled');
    }

    public static function tenantId(): string
    {
        return (string) config('demo.tenant_id', 'bank-2');
    }

    public static function active(): bool
    {
        if (! self::enabled()) {
            return false;
        }

        if (! function_exists('tenancy') || ! tenancy()->initialized) {
            return false;
        }

        return (string) tenant('id') === self::tenantId();
    }

    public static function hostLooksLikeDemoTenant(?string $host): bool
    {
        if (! $host) {
            return false;
        }

        $tenantId = self::tenantId();

        return $host === $tenantId || str_starts_with($host, $tenantId.'.');
    }

    public static function sessionKey(?string $tenantId = null): string
    {
        $version = (int) config('demo.state_version', 1);
        $tenantId ??= self::tenantId();

        return "demo.state.v{$version}.{$tenantId}";
    }
}
