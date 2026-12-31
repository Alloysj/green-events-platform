<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class CreateEvent extends DemoPage
{
    protected static ?string $slug = 'demo/events/create';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Create event';

    public ?array $data = [];

    public function mount(): void
    {
        parent::mount();
        $this->form->fill([
            'requires_risk_approval' => false,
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
        $event = app(DemoActions::class)->createEvent($this->form->getState());
        Notification::make()->title('Event created')->success()->send();
        $this->redirect(ViewEvent::getUrl(['record' => $event['id']]));
    }
}
