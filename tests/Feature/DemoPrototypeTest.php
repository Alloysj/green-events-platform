<?php

namespace Tests\Feature;

use App\Demo\DemoActions;
use App\Demo\DemoMode;
use App\Demo\DemoSampleFiles;
use App\Demo\DemoStateStore;
use App\Models\Domains\Events\Event;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DemoPrototypeTest extends TestCase
{
    use RefreshDatabase;

    protected function migrateFreshUsing(): array
    {
        return [
            '--path' => database_path('migrations/system'),
            '--realpath' => true,
        ];
    }

    protected function tearDown(): void
    {
        foreach (['bank-2', 'bank-8', 'bank-9', 'tenant_bank-2', 'tenant_bank-8', 'tenant_bank-9'] as $name) {
            $path = database_path($name);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_demo_mode_is_disabled_by_default(): void
    {
        $this->assertFalse((bool) config('demo.enabled'));
        $this->assertFalse(DemoMode::enabled());
        $this->assertSame('bank-2', config('demo.tenant_id'));
    }

    public function test_demo_activation_is_restricted_to_bank_2(): void
    {
        config(['demo.enabled' => true]);

        $this->bootstrapTenant('bank-2', 'bank-2.localhost');
        $this->assertTrue(DemoMode::active());
        tenancy()->end();

        $this->bootstrapTenant('bank-9', 'bank-9.localhost');
        $this->assertFalse(DemoMode::active());
        tenancy()->end();
    }

    public function test_fixed_presenter_can_login_and_logout(): void
    {
        config(['demo.enabled' => true, 'tenancy.central_domains' => ['localhost']]);
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');

        $this->assertTrue(Hash::check(config('demo.presenter.password'), $user->fresh()->password));
        tenancy()->end();

        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app')
            ->assertOk();

        $this->post('http://bank-2.localhost/app/logout', [], ['HTTP_HOST' => 'bank-2.localhost'])
            ->assertRedirect();

        $this->assertGuest();
        tenancy()->end();
    }

    public function test_fixture_initialization_refresh_isolation_and_reset(): void
    {
        config(['demo.enabled' => true]);
        $this->bootstrapPresenter('bank-2', 'bank-2.localhost');

        $store = app(DemoStateStore::class);
        $first = $store->ensureInitialized();

        $this->assertCount(12, $first['events']);
        $this->assertCount(10, $first['vendors']);
        $this->assertCount(5, $first['categories']);
        $this->assertCount(15, $first['evidence']);
        $this->assertCount(6, $first['reports']);
        $this->assertGreaterThanOrEqual(20, count($first['activities']));
        $this->assertSame('Bank-2 Sustainability Forum', $first['events']['evt-forum']['name']);
        $this->assertSame('revoked', $first['vendor_approvals']['vap-10']['status']);
        $this->assertArrayHasKey('act-20', $first['activities']);

        app(DemoActions::class)->approveVendor('ven-harvest', null, 'Walkthrough approval');
        $afterApproval = $store->ensureInitialized();
        $this->assertCount(11, $afterApproval['vendor_approvals']);
        $this->assertSame('revoked', $afterApproval['vendor_approvals']['vap-10']['status']);
        $this->assertSame('ven-baobab', $afterApproval['vendor_approvals']['vap-10']['vendor_id']);
        $this->assertArrayHasKey('act-20', $afterApproval['activities']);
        $this->assertGreaterThan(20, count($afterApproval['activities']));

        app(DemoActions::class)->createEvent(['name' => 'Session Event', 'requires_risk_approval' => false]);
        $this->assertCount(13, $store->ensureInitialized()['events']);

        $store->forget();
        $this->assertCount(12, $store->ensureInitialized()['events']);

        app(DemoActions::class)->createEvent(['name' => 'Resettable Event']);
        app(DemoActions::class)->reset();
        $this->assertCount(12, $store->ensureInitialized()['events']);
        $this->assertArrayNotHasKey('evt-new-1', $store->ensureInitialized()['events']);

        tenancy()->end();
    }

    public function test_demo_actions_do_not_write_operational_records(): void
    {
        config(['demo.enabled' => true]);
        $this->bootstrapPresenter('bank-2', 'bank-2.localhost');

        $this->assertSame(0, Event::query()->count());

        app(DemoActions::class)->createEvent(['name' => 'Demo only event']);
        app(DemoActions::class)->requestApproval('evt-forum');

        $this->assertSame(0, Event::query()->count());
        $this->assertDatabaseCount('events', 0);

        tenancy()->end();
    }

    public function test_operational_download_routes_are_blocked_in_demo_mode(): void
    {
        config(['demo.enabled' => true, 'tenancy.central_domains' => ['localhost']]);
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        tenancy()->end();

        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/evidence/1/download')
            ->assertForbidden();

        tenancy()->end();
    }

    public function test_approval_rejection_completion_and_publication_stay_in_sync(): void
    {
        config(['demo.enabled' => true]);
        $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        $actions = app(DemoActions::class);
        $store = app(DemoStateStore::class);

        $actions->requestApproval('evt-forum');
        $this->assertSame('pending_approval', $store->require('events', 'evt-forum')['status']);

        $pending = $actions->pendingApprovalTypes($store->require('events', 'evt-forum'), $store->ensureInitialized());
        $this->assertArrayHasKey('esg', $pending);
        $this->assertArrayHasKey('procurement', $pending);
        $this->assertArrayHasKey('risk', $pending);

        $actions->recordApproval('evt-forum', 'esg', 'reject', 'Needs a revised agenda');
        $this->assertSame('draft', $store->require('events', 'evt-forum')['status']);

        $actions->requestApproval('evt-forum');
        $actions->recordApproval('evt-forum', 'esg', 'approve');
        $actions->recordApproval('evt-forum', 'procurement', 'approve');
        $this->assertSame('pending_approval', $store->require('events', 'evt-forum')['status']);
        $actions->recordApproval('evt-forum', 'risk', 'approve');
        $this->assertSame('approved', $store->require('events', 'evt-forum')['status']);

        try {
            $actions->completeEvent('evt-offsite');
            $this->fail('Draft events must not complete.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->assertNotEmpty($e->errors());
        }

        $actions->completeEvent('evt-forum');
        $actions->publishEventReport('evt-forum');

        $event = $store->require('events', 'evt-forum');
        $this->assertSame('report_published', $event['status']);

        $published = array_values(array_filter($store->ensureInitialized()['reports'], fn (array $report): bool => $report['event_id'] === 'evt-forum'));
        $this->assertNotEmpty($published);
        $this->assertSame('published', $published[0]['status']);

        $dashboard = $actions->dashboard();
        $this->assertSame(12, $dashboard['event_total']);
        $this->assertSame(2, $dashboard['events_by_status']['draft']);

        tenancy()->end();
    }

    public function test_evidence_linking_and_authenticated_sample_download(): void
    {
        config(['demo.enabled' => true, 'tenancy.central_domains' => ['localhost']]);
        DemoSampleFiles::ensureBundled();
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        app(DemoStateStore::class)->ensureInitialized();

        $created = app(DemoActions::class)->addSampleEvidence('generic-note', [
            ['type' => 'event', 'id' => 'evt-forum', 'tag' => null],
        ]);
        tenancy()->end();

        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/demo-files/evidence/'.$created['id'].'/download')
            ->assertOk();

        auth()->logout();

        $this->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/demo-files/evidence/ev-01/download')
            ->assertRedirect('/app/login');

        tenancy()->end();
    }

    public function test_json_and_sample_pdf_downloads_work_without_pdf_binary(): void
    {
        config([
            'demo.enabled' => true,
            'tenancy.central_domains' => ['localhost'],
            'reporting.pdf_binary' => null,
        ]);
        DemoSampleFiles::ensureBundled();
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        app(DemoStateStore::class)->ensureInitialized();

        app(DemoActions::class)->updateReport('rep-eldoret', [
            'title' => 'Edited Eldoret disclosure pack',
            'event_id' => 'evt-eldoret',
        ]);
        tenancy()->end();

        $json = $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/demo-files/reports/rep-eldoret/json');

        $json->assertOk();
        $jsonBody = method_exists($json, 'streamedContent') ? $json->streamedContent() : $json->getContent();
        $this->assertStringContainsString('Edited Eldoret disclosure pack', $jsonBody);

        $pdf = $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/demo-files/reports/rep-eldoret/pdf');

        $pdf->assertOk();
        $pdfPath = $pdf->getFile()?->getPathname() ?: null;
        $pdfBody = $pdfPath ? file_get_contents($pdfPath) : $pdf->getContent();
        $this->assertStringContainsString('%PDF', (string) $pdfBody);
        $this->assertStringContainsString('Illustrative demo report', (string) $pdfBody);

        tenancy()->end();
    }

    public function test_session_authenticated_demo_downloads_initialize_tenancy_before_auth(): void
    {
        config(['demo.enabled' => true, 'tenancy.central_domains' => ['localhost']]);
        DemoSampleFiles::ensureBundled();
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        $loginKey = auth()->guard('web')->getName();
        tenancy()->end();
        auth()->forgetGuards();

        $this->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->withSession([$loginKey => $user->getAuthIdentifier()])
            ->get('http://bank-2.localhost/app/demo-files/reports/rep-eldoret/preview')
            ->assertOk()
            ->assertSee('HTML preview generated from the current session.');

        $this->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->withSession([$loginKey => $user->getAuthIdentifier()])
            ->get('http://bank-2.localhost/app/demo-files/evidence/ev-01/download')
            ->assertOk();

        tenancy()->end();
    }

    public function test_demo_screens_are_available_for_bank_2_and_hidden_when_disabled(): void
    {
        config(['tenancy.central_domains' => ['localhost']]);
        $user = $this->bootstrapPresenter('bank-2', 'bank-2.localhost');
        tenancy()->end();

        config(['demo.enabled' => false]);
        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/events')
            ->assertOk();

        config(['demo.enabled' => true]);
        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app')
            ->assertOk()
            ->assertSee('Bank-2 Sustainability Forum')
            ->assertSee('Events by status')
            ->assertSee('Vendor approvals')
            ->assertSee('Needs review')
            ->assertSee('Create an event');

        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-2.localhost'])
            ->get('http://bank-2.localhost/app/events')
            ->assertOk()
            ->assertSee('Bank-2 Sustainability Forum');

        tenancy()->end();
    }

    public function test_other_tenants_keep_operational_screens_when_demo_is_enabled(): void
    {
        config(['demo.enabled' => true, 'tenancy.central_domains' => ['localhost']]);
        $user = $this->bootstrapPresenter('bank-8', 'bank-8.localhost', 'admin@bank-8.test');
        tenancy()->end();

        $this->actingAs($user)
            ->withServerVariables(['HTTP_HOST' => 'bank-8.localhost'])
            ->get('http://bank-8.localhost/app/events')
            ->assertOk()
            ->assertDontSee('Bank-2 Sustainability Forum');

        tenancy()->end();
    }

    private function bootstrapPresenter(string $tenantId, string $domain, ?string $email = null): User
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->bootstrapTenant($tenantId, $domain);

        Role::firstOrCreate(['name' => Roles::TENANT_ADMIN, 'guard_name' => 'web']);

        $user = User::query()->create([
            'name' => config('demo.presenter.name'),
            'email' => $email ?: config('demo.presenter.email'),
            'password' => config('demo.presenter.password'),
        ]);
        $user->assignRole(Roles::TENANT_ADMIN);

        return $user;
    }

    private function bootstrapTenant(string $tenantId, string $domain): Tenant
    {
        $tenant = Tenant::query()->find($tenantId);

        if (! $tenant) {
            $tenant = Tenant::create([
                'id' => $tenantId,
                'database' => 'tenant_'.$tenantId,
            ]);
            $tenant->domains()->create(['domain' => $domain]);
        }

        $tenant->createDatabase();
        tenancy()->initialize($tenant);

        Artisan::call('migrate:fresh', [
            '--path' => database_path('migrations/tenant'),
            '--realpath' => true,
            '--force' => true,
        ]);

        return $tenant;
    }
}
