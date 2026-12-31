<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\TenantProvisioner;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('system:migrate', function () {
    $this->call('migrate', [
        '--path' => database_path('migrations/system'),
        '--realpath' => true,
        '--force' => true,
    ]);
})->purpose('Run system database migrations');

Artisan::command('tenant:provision {tenantId} {domain} {--admin-name=Admin} {--admin-email=admin@example.com} {--admin-password=password} {--database=}', function () {
    $tenant = app(TenantProvisioner::class)->provision(
        $this->argument('tenantId'),
        $this->argument('domain'),
        (string) $this->option('admin-name'),
        (string) $this->option('admin-email'),
        (string) $this->option('admin-password'),
        $this->option('database') ?: null,
    );

    $this->info('Provisioned tenant '.$tenant->id);
})->purpose('Create tenant record, database, migrations, and admin user');

Artisan::command('demo:provision {--domain=bank-2.localhost}', function () {
    if (! config('demo.enabled') && ! app()->environment(['local', 'testing'])) {
        $this->error('Enable DEMO_ENABLED or run in a local/testing environment.');

        return 1;
    }

    $tenantId = (string) config('demo.tenant_id', 'bank-2');
    $domain = (string) $this->option('domain');
    $presenter = config('demo.presenter');

    $tenant = \App\Models\Tenant::query()->find($tenantId);

    if (! $tenant) {
        $tenant = app(\App\Services\TenantProvisioner::class)->provision(
            $tenantId,
            $domain,
            $presenter['name'],
            $presenter['email'],
            $presenter['password'],
        );
        $this->info('Provisioned demo tenant '.$tenant->id);
    } else {
        $this->info('Demo tenant '.$tenantId.' already exists.');
        if (! $tenant->domains()->where('domain', $domain)->exists()) {
            $tenant->domains()->create(['domain' => $domain]);
        }
    }

    tenancy()->initialize($tenant);

    try {
        $user = \App\Models\User::query()->firstOrCreate(
            ['email' => $presenter['email']],
            [
                'name' => $presenter['name'],
                'password' => $presenter['password'],
            ]
        );

        $user->name = $presenter['name'];
        $user->password = $presenter['password'];
        $user->save();

        $role = \Spatie\Permission\Models\Role::firstOrCreate([
            'name' => \App\Support\Roles::TENANT_ADMIN,
            'guard_name' => 'web',
        ]);
        $user->assignRole($role);
    } finally {
        tenancy()->end();
    }

    \App\Demo\DemoSampleFiles::ensureBundled();

    $this->info('Presenter account ready: '.$presenter['email']);
    $this->comment('Use the password documented in docs/prototype/presenter-guide.md');

    return 0;
})->purpose('Provision the bank-2 demo tenant and fixed presenter account');
