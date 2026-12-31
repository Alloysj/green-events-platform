<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

class EditVendorCategory extends DemoPage
{
    protected static ?string $slug = 'demo/vendor-categories/{record}/edit';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Edit vendor category';

    public string $record;

    public ?array $data = [];

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        $this->form->fill(app(DemoStateStore::class)->require('categories', $this->record));
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),
            Forms\Components\TextInput::make('slug')->required(),
            Forms\Components\Textarea::make('description')->rows(3),
        ])->statePath('data');
    }

    public function save(): void
    {
        app(DemoActions::class)->updateCategory($this->record, $this->form->getState());
        Notification::make()->title('Category updated')->success()->send();
        $this->redirect(ListVendorCategories::getUrl());
    }
}
