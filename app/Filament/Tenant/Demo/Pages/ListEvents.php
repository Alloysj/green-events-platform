<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoQuery;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Concerns\HasDemoList;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ListEvents extends DemoPage
{
    use HasDemoList;

    protected static ?string $slug = 'demo/events';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 1;

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.tenant.demo.events-index';

    protected static ?string $title = 'Events';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Create event')
                ->url(CreateEvent::getUrl()),
        ];
    }

    public function getRecords(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $records = DemoQuery::filter(
            $state['events'],
            $this->search,
            ['name', 'status', 'id'],
            function (array $event): bool {
                return $this->statusFilter === '' || $event['status'] === $this->statusFilter;
            }
        );

        return $this->paginateRecords($records);
    }

    public function requestApproval(string $id): void
    {
        app(DemoActions::class)->requestApproval($id);
        Notification::make()->title('Approval requested')->success()->send();
    }

    public function completeEvent(string $id): void
    {
        app(DemoActions::class)->completeEvent($id);
        Notification::make()->title('Event completed')->success()->send();
    }
}
