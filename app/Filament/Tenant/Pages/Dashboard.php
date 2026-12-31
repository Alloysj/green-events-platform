<?php

namespace App\Filament\Tenant\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoMode;
use App\Demo\DemoStateStore;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function mount(): void
    {
        if (DemoMode::active()) {
            app(DemoStateStore::class)->ensureInitialized();
        }
    }

    public function getView(): string
    {
        if (DemoMode::active()) {
            return 'filament.tenant.demo.dashboard';
        }

        return parent::getView();
    }

    public function getWidgets(): array
    {
        if (DemoMode::active()) {
            return [];
        }

        return parent::getWidgets();
    }

    public function demoStats(): array
    {
        return app(DemoActions::class)->dashboard();
    }
}
