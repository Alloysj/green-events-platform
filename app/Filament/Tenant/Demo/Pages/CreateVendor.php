<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class CreateVendor extends DemoPage
{
    protected static ?string $slug = 'demo/vendors/create';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Create vendor';

    public ?array $data = [];

    public function mount(): void
    {
        parent::mount();
        $this->form->fill(['is_active' => true]);
    }

    public function form(Form $form): Form
    {
        return $form->schema($this->fields())->statePath('data');
    }

    public function save(): void
    {
        app(DemoActions::class)->createVendor($this->form->getState());
        Notification::make()->title('Vendor created')->success()->send();
        $this->redirect(ListVendors::getUrl());
    }

    private function fields(): array
    {
        $categories = [];
        foreach (app(DemoStateStore::class)->ensureInitialized()['categories'] as $category) {
            $categories[$category['id']] = $category['name'];
        }

        return [
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\Select::make('category_id')->label('Category')->options($categories)->searchable(),
            Forms\Components\TextInput::make('contact_name')->label('Contact Name')->maxLength(255),
            Forms\Components\TextInput::make('email')->email()->maxLength(255),
            Forms\Components\TextInput::make('phone')->maxLength(50),
            Forms\Components\Textarea::make('address')->rows(2),
            Forms\Components\Textarea::make('notes')->rows(3),
            Forms\Components\Toggle::make('is_active')->label('Active')->default(true),
        ];
    }
}
