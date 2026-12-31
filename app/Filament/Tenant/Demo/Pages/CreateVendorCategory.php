<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;

class CreateVendorCategory extends DemoPage
{
    protected static ?string $slug = 'demo/vendor-categories/create';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Create vendor category';

    public ?array $data = [];

    public function mount(): void
    {
        parent::mount();
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->live(onBlur: true)->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),
            Forms\Components\TextInput::make('slug')->required()->helperText('Unique URL-friendly identifier. Auto-generated from Name but editable.'),
            Forms\Components\Textarea::make('description')->rows(3),
        ])->statePath('data');
    }

    public function save(): void
    {
        app(DemoActions::class)->createCategory($this->form->getState());
        Notification::make()->title('Category created')->success()->send();
        $this->redirect(ListVendorCategories::getUrl());
    }
}
