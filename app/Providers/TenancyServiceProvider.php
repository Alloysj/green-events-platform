<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\TenancyEnded;
use Stancl\Tenancy\Events\TenancyInitialized;
use Stancl\Tenancy\Listeners\BootstrapTenancy;
use Stancl\Tenancy\Listeners\RevertToCentralContext;

# Wires stancl tenancy lifecycle events to the database bootstrappers.
# Without these listeners, tenancy()->initialize() marks tenancy as initialized
# but never switches the default connection to the tenant database, and
# tenancy()->end() never reconnects to the central database.
# Tenant database creation stays explicit in TenantProvisioner and Tenant::createDatabase().
class TenancyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(TenancyInitialized::class, BootstrapTenancy::class);
        Event::listen(TenancyEnded::class, RevertToCentralContext::class);
    }
}
