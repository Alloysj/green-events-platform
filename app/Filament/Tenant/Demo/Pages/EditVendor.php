<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class EditVendor extends DemoPage
{
    protected static ?string $slug = 'demo/vendors/{record}/edit';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Edit vendor';

    public string $record;

    public ?array $data = [];

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        $vendor = app(DemoStateStore::class)->require('vendors', $this->record);
        $this->form->fill($vendor);
    }

    public function form(Form $form): Form
    {
        $categories = [];
        foreach (app(DemoStateStore::class)->ensureInitialized()['categories'] as $category) {
            $categories[$category['id']] = $category['name'];
        }

        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(255),
            Forms\Components\Select::make('category_id')->label('Category')->options($categories)->searchable(),
            Forms\Components\TextInput::make('contact_name')->label('Contact Name')->maxLength(255),
            Forms\Components\TextInput::make('email')->email()->maxLength(255),
            Forms\Components\TextInput::make('phone')->maxLength(50),
            Forms\Components\Textarea::make('address')->rows(2),
            Forms\Components\Textarea::make('notes')->rows(3),
            Forms\Components\Toggle::make('is_active')->label('Active'),
        ])->statePath('data');
    }

    public function save(): void
    {
        app(DemoActions::class)->updateVendor($this->record, $this->form->getState());
        Notification::make()->title('Vendor updated')->success()->send();
        $this->redirect(ListVendors::getUrl());
    }
}
