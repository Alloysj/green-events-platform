<?php

namespace App\Filament\Tenant\Demo;

use App\Demo\DemoMode;
use App\Demo\DemoStateStore;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Model;

abstract class DemoPage extends Page
{
    protected static bool $shouldRegisterNavigation = false;

    public function bootDemoState(): void
    {
        app(DemoStateStore::class)->ensureInitialized();
    }

    public static function canAccess(): bool
    {
        return DemoMode::active() && auth()->check();
    }

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null): string
    {
        $url = parent::getUrl($parameters, $isAbsolute, $panel, $tenant);

        return str_replace('/demo/', '/', $url);
    }

    public function mount(): void
    {
        $this->bootDemoState();
    }

    public function recacheHeaderActions(): void
    {
        $this->cachedHeaderActions = [];
        $this->cacheHeaderActions();
    }
}
