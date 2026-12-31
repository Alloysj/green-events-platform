<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class CreateReport extends DemoPage
{
    protected static ?string $slug = 'demo/reports/create';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Create report';

    public ?array $data = [];

    public function mount(): void
    {
        parent::mount();
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form->schema($this->fields())->statePath('data');
    }

    public function save(): void
    {
        $report = app(DemoActions::class)->createReport($this->form->getState());
        Notification::make()->title('Report created')->success()->send();
        $this->redirect(EditReport::getUrl(['record' => $report['id']]));
    }

    private function fields(): array
    {
        $events = [];
        foreach (app(DemoStateStore::class)->ensureInitialized()['events'] as $event) {
            $events[$event['id']] = $event['name'];
        }

        return [
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\Select::make('event_id')->label('Event')->options($events)->searchable(),
        ];
    }
}
