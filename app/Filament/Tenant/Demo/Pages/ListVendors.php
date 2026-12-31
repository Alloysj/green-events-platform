<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoQuery;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Concerns\HasDemoList;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class ListVendors extends DemoPage
{
    use HasDemoList;

    protected static ?string $slug = 'demo/vendors';

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Vendors';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 2;

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.tenant.demo.vendors-index';

    protected static ?string $title = 'Vendors';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')->label('Create vendor')->url(CreateVendor::getUrl()),
        ];
    }

    public function getRecords(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $actions = app(DemoActions::class);
        $records = [];

        foreach ($state['vendors'] as $vendor) {
            $vendor['category_name'] = $state['categories'][$vendor['category_id']]['name'] ?? '—';
            $vendor['badge'] = $actions->vendorBadge($vendor['id'], $state);
            $records[] = $vendor;
        }

        $records = DemoQuery::filter(
            $records,
            $this->search,
            ['name', 'contact_name', 'email', 'category_name'],
            function (array $vendor): bool {
                if ($this->statusFilter === '') {
                    return true;
                }
                if ($this->statusFilter === 'inactive') {
                    return ! $vendor['is_active'];
                }

                return ($vendor['badge']['key'] ?? '') === $this->statusFilter;
            }
        );

        return $this->paginateRecords($records);
    }

    public function approveVendorAction(): Action
    {
        return Action::make('approveVendor')
            ->label('Approve')
            ->form([
                Forms\Components\DateTimePicker::make('expires_at')->label('Expires at'),
                Forms\Components\Textarea::make('notes')->label('Notes')->rows(3),
            ])
            ->action(function (array $arguments, array $data): void {
                $id = $arguments['id'];
                $renewal = (bool) ($arguments['renewal'] ?? false);
                app(DemoActions::class)->approveVendor($id, $data['expires_at'] ?? null, $data['notes'] ?? null, $renewal);
                Notification::make()->title($renewal ? 'Vendor approval renewed' : 'Vendor approved')->success()->send();
            });
    }

    public function revokeVendor(string $id): void
    {
        app(DemoActions::class)->revokeVendor($id, 'Revoked from demo vendor list.');
        Notification::make()->title('Vendor approval revoked')->success()->send();
    }

    public function deleteVendor(string $id): void
    {
        try {
            app(DemoActions::class)->deleteVendor($id);
            Notification::make()->title('Vendor deleted')->success()->send();
        } catch (ValidationException $e) {
            Notification::make()->title($e->getMessage() ?: collect($e->errors())->flatten()->first())->danger()->send();
        }
    }
}
