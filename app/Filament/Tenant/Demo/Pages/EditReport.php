<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;

class EditReport extends DemoPage
{
    protected static ?string $slug = 'demo/reports/{record}/edit';

    protected static string $view = 'filament.tenant.demo.report-edit';

    protected static ?string $title = 'Edit report';

    public string $record;

    public ?array $data = [];

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        $report = app(DemoStateStore::class)->require('reports', $this->record);
        $this->form->fill([
            'title' => $report['title'],
            'event_id' => $report['event_id'],
        ]);
    }

    public function form(Form $form): Form
    {
        $events = [];
        foreach (app(DemoStateStore::class)->ensureInitialized()['events'] as $event) {
            $events[$event['id']] = $event['name'];
        }

        return $form->schema([
            Forms\Components\TextInput::make('title')->required()->maxLength(255),
            Forms\Components\Select::make('event_id')->label('Event')->options($events)->searchable(),
        ])->statePath('data');
    }

    public function report(): array
    {
        return app(DemoStateStore::class)->require('reports', $this->record);
    }

    public function save(): void
    {
        app(DemoActions::class)->updateReport($this->record, $this->form->getState());
        Notification::make()->title('Report updated')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Preview')
                ->url(url('/app/demo-files/reports/'.$this->record.'/preview'))
                ->openUrlInNewTab(),
            Action::make('json')
                ->label('Download JSON')
                ->url(url('/app/demo-files/reports/'.$this->record.'/json'))
                ->openUrlInNewTab(),
            Action::make('pdf')
                ->label('Download sample PDF')
                ->url(url('/app/demo-files/reports/'.$this->record.'/pdf'))
                ->openUrlInNewTab()
                ->tooltip('Downloads a bundled illustrative sample PDF. It does not reflect newly edited report content.'),
        ];
    }
}
