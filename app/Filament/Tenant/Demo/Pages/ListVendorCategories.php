<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoQuery;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Concerns\HasDemoList;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;

class ListVendorCategories extends DemoPage
{
    use HasDemoList;

    protected static ?string $slug = 'demo/vendor-categories';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Vendor Categories';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 3;

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.tenant.demo.categories-index';

    protected static ?string $title = 'Vendor Categories';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')->label('Create category')->url(CreateVendorCategory::getUrl()),
        ];
    }

    public function getRecords(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $records = [];
        foreach ($state['categories'] as $category) {
            $category['vendors_count'] = count(array_filter($state['vendors'], fn (array $vendor): bool => ($vendor['category_id'] ?? null) === $category['id']));
            $records[] = $category;
        }

        $records = DemoQuery::filter($records, $this->search, ['name', 'slug', 'description']);

        return $this->paginateRecords($records);
    }

    public function deleteCategory(string $id): void
    {
        try {
            app(DemoActions::class)->deleteCategory($id);
            Notification::make()->title('Category deleted')->success()->send();
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first() ?: 'Unable to delete category')->danger()->send();
        }
    }
}
