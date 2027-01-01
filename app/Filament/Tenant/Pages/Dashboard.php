<?php

namespace App\Filament\Tenant\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoMode;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Pages\EditReport;
use App\Filament\Tenant\Demo\Pages\EditVendor;
use App\Filament\Tenant\Demo\Pages\EditVendorCategory;
use App\Filament\Tenant\Demo\Pages\ListEvidence;
use App\Filament\Tenant\Demo\Pages\ViewEvent;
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

    public function activityLink(array $activity): ?array
    {
        return match ($activity['subject_type'] ?? null) {
            'event' => [
                'label' => 'View event',
                'url' => ViewEvent::getUrl(['record' => $activity['subject_id']]),
            ],
            'vendor' => [
                'label' => 'View vendor',
                'url' => EditVendor::getUrl(['record' => $activity['subject_id']]),
            ],
            'report' => [
                'label' => 'View report',
                'url' => EditReport::getUrl(['record' => $activity['subject_id']]),
            ],
            'evidence' => [
                'label' => 'Evidence locker',
                'url' => ListEvidence::getUrl(),
            ],
            'category' => [
                'label' => 'View category',
                'url' => EditVendorCategory::getUrl(['record' => $activity['subject_id']]),
            ],
            default => null,
        };
    }

    public function activityTone(array $activity): string
    {
        $action = (string) ($activity['action'] ?? '');

        return match (true) {
            str_contains($action, 'revoked') || str_contains($action, 'rejected') || str_contains($action, 'expired') => 'danger',
            str_contains($action, 'published') || str_contains($action, 'approved') || str_contains($action, 'completed') => 'success',
            str_contains($action, 'approval') || str_contains($action, 'pending') => 'warning',
            default => 'neutral',
        };
    }

    public function activityIcon(array $activity): string
    {
        $action = (string) ($activity['action'] ?? '');

        return match (true) {
            str_contains($action, 'evidence') => 'heroicon-o-paper-clip',
            str_contains($action, 'report') && str_contains($action, 'published') => 'heroicon-o-check-circle',
            str_contains($action, 'report') => 'heroicon-o-document-text',
            str_contains($action, 'revoked') || str_contains($action, 'rejected') => 'heroicon-o-exclamation-triangle',
            str_contains($action, 'expired') || str_contains($action, 'approval') => 'heroicon-o-clock',
            str_contains($action, 'vendor') => 'heroicon-o-building-storefront',
            str_contains($action, 'created') || str_contains($action, 'updated') => 'heroicon-o-pencil-square',
            default => 'heroicon-o-calendar-days',
        };
    }
}
