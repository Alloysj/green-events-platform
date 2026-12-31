<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoQuery;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Concerns\HasDemoList;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;

class ListReports extends DemoPage
{
    use HasDemoList;

    protected static ?string $slug = 'demo/reports';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Reports';

    protected static ?string $navigationGroup = 'Reporting';

    protected static ?int $navigationSort = 5;

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.tenant.demo.reports-index';

    protected static ?string $title = 'Reports';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')->label('Create report')->url(CreateReport::getUrl()),
        ];
    }

    public function getRecords(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $records = [];
        foreach ($state['reports'] as $report) {
            $report['event_name'] = $report['event_id'] ? ($state['events'][$report['event_id']]['name'] ?? $report['event_id']) : '—';
            $report['exports_count'] = count(array_filter($state['exports'], fn (array $export): bool => $export['report_id'] === $report['id']));
            $records[] = $report;
        }

        $records = DemoQuery::filter(
            $records,
            $this->search,
            ['title', 'status', 'event_name'],
            fn (array $report): bool => $this->statusFilter === '' || $report['status'] === $this->statusFilter
        );

        return $this->paginateRecords($records);
    }
}
