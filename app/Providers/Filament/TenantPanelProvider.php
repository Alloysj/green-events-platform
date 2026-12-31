<?php

namespace App\Providers\Filament;

use App\Filament\Tenant\Demo\Pages\CreateEvent;
use App\Filament\Tenant\Demo\Pages\CreateReport;
use App\Filament\Tenant\Demo\Pages\CreateVendor;
use App\Filament\Tenant\Demo\Pages\CreateVendorCategory;
use App\Filament\Tenant\Demo\Pages\EditEvent;
use App\Filament\Tenant\Demo\Pages\EditEvidence;
use App\Filament\Tenant\Demo\Pages\EditReport;
use App\Filament\Tenant\Demo\Pages\EditVendor;
use App\Filament\Tenant\Demo\Pages\EditVendorCategory;
use App\Filament\Tenant\Demo\Pages\ListEvents;
use App\Filament\Tenant\Demo\Pages\ListEvidence;
use App\Filament\Tenant\Demo\Pages\ListReports;
use App\Filament\Tenant\Demo\Pages\ListVendorCategories;
use App\Filament\Tenant\Demo\Pages\ListVendors;
use App\Filament\Tenant\Demo\Pages\ViewEvent;
use App\Filament\Tenant\Pages\Dashboard;
use App\Filament\Tenant\Resources\EvidenceArtifactResource;
use App\Filament\Tenant\Resources\EventResource;
use App\Filament\Tenant\Resources\ReportResource;
use App\Filament\Tenant\Resources\VendorCategoryResource;
use App\Filament\Tenant\Resources\VendorResource;
use App\Http\Middleware\GuardOperationalDemoAccess;
use Filament\View\PanelsRenderHook;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

class TenantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $domain = config('app.domain');

        $panel = $panel
            ->id('tenant')
            ->path('app')
            ->login()
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Tenant/Resources'), for: 'App\Filament\Tenant\Resources')
            ->resources([
                EventResource::class,
                VendorResource::class,
                VendorCategoryResource::class,
                EvidenceArtifactResource::class,
                ReportResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Tenant/Pages'), for: 'App\Filament\Tenant\Pages')
            ->pages([
                Dashboard::class,
                CreateEvent::class,
                EditEvent::class,
                ViewEvent::class,
                ListEvents::class,
                CreateVendor::class,
                EditVendor::class,
                ListVendors::class,
                CreateVendorCategory::class,
                EditVendorCategory::class,
                ListVendorCategories::class,
                EditEvidence::class,
                ListEvidence::class,
                CreateReport::class,
                EditReport::class,
                ListReports::class,
            ])
            ->renderHook(PanelsRenderHook::TOPBAR_END, fn () => view('filament.tenant.demo.chrome'))
            ->discoverWidgets(in: app_path('Filament/Tenant/Widgets'), for: 'App\Filament\Tenant\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                ...(app()->environment(['local', 'testing'])
                    ? [InitializeTenancyByDomain::class]
                    : [InitializeTenancyByDomainOrSubdomain::class, PreventAccessFromCentralDomains::class]),
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                GuardOperationalDemoAccess::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->persistentMiddleware(
                app()->environment(['local', 'testing'])
                    ? [InitializeTenancyByDomain::class]
                    : [InitializeTenancyByDomainOrSubdomain::class, PreventAccessFromCentralDomains::class]
            );

        if (! empty($domain) && ! app()->environment(['local', 'testing'])) {
            $panel->domain('{tenant}.'.$domain);
        }

        return $panel;
    }
}
