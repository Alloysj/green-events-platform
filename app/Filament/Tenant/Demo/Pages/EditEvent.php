<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class EditEvent extends DemoPage
{
    protected static ?string $slug = 'demo/events/{record}/edit';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Edit event';

    public string $record;

    public ?array $data = [];

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        $event = app(DemoStateStore::class)->require('events', $this->record);
        $this->form->fill([
            'name' => $event['name'],
            'requires_risk_approval' => $event['requires_risk_approval'],
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Event Name')->required()->maxLength(255),
            Forms\Components\Toggle::make('requires_risk_approval')->label('Requires Risk/Compliance Approval'),
        ])->statePath('data');
    }

    public function save(): void
    {
        app(DemoActions::class)->updateEvent($this->record, $this->form->getState());
        Notification::make()->title('Event updated')->success()->send();
        $this->redirect(ViewEvent::getUrl(['record' => $this->record]));
    }
}
