<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;

class ViewEvent extends DemoPage
{
    protected static ?string $slug = 'demo/events/{record}';

    protected static string $view = 'filament.tenant.demo.event-view';

    public string $record;

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        app(DemoStateStore::class)->require('events', $this->record);
    }

    public function getTitle(): string
    {
        return $this->event()['name'] ?: 'Event';
    }

    public function event(): array
    {
        return app(DemoStateStore::class)->require('events', $this->record);
    }

    public function related(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $event = $this->event();

        $approvals = array_values(array_filter($state['event_approvals'], fn (array $row): bool => $row['event_id'] === $event['id']));
        $history = array_values(array_filter($state['event_histories'], fn (array $row): bool => $row['event_id'] === $event['id']));
        usort($history, fn (array $a, array $b): int => strcmp($a['changed_at'], $b['changed_at']));

        $evidence = [];
        foreach ($state['evidence'] as $item) {
            foreach ($item['links'] as $link) {
                if ($link['type'] === 'event' && $link['id'] === $event['id']) {
                    $evidence[] = $item;
                }
            }
        }

        $reports = array_values(array_filter($state['reports'], fn (array $row): bool => $row['event_id'] === $event['id']));

        return compact('approvals', 'history', 'evidence', 'reports');
    }

    protected function getHeaderActions(): array
    {
        $event = $this->event();
        $actions = [
            Action::make('edit')->label('Edit')->url(EditEvent::getUrl(['record' => $event['id']])),
        ];

        if ($event['status'] === 'draft') {
            $actions[] = Action::make('requestApproval')
                ->label('Request Approval')
                ->requiresConfirmation()
                ->action(function (): void {
                    app(DemoActions::class)->requestApproval($this->record);
                    $this->recacheHeaderActions();
                    Notification::make()->title('Approval requested')->success()->send();
                });
        }

        if ($event['status'] === 'pending_approval') {
            $pending = app(DemoActions::class)->pendingApprovalTypes($event, app(DemoStateStore::class)->ensureInitialized());
            $actions[] = Action::make('recordApproval')
                ->label('Record Approval')
                ->form([
                    Forms\Components\Select::make('type')->label('Approval Type')->options($pending)->default(array_key_first($pending))->required(),
                    Forms\Components\Radio::make('decision')->label('Decision')->options([
                        'approve' => 'Approve',
                        'reject' => 'Reject',
                    ])->default('approve')->required(),
                    Forms\Components\Textarea::make('notes')->label('Notes')->rows(3),
                ])
                ->action(function (array $data): void {
                    app(DemoActions::class)->recordApproval($this->record, $data['type'], $data['decision'], $data['notes'] ?? null);
                    $this->recacheHeaderActions();
                    Notification::make()->title('Approval recorded')->success()->send();
                });
        }

        if ($event['status'] === 'approved') {
            $actions[] = Action::make('complete')
                ->label('Complete Event')
                ->requiresConfirmation()
                ->action(function (): void {
                    app(DemoActions::class)->completeEvent($this->record);
                    $this->recacheHeaderActions();
                    Notification::make()->title('Event completed')->success()->send();
                });
        }

        if ($event['status'] === 'completed') {
            $reports = $this->related()['reports'];
            $options = [];
            foreach ($reports as $report) {
                $options[$report['id']] = $report['title'];
            }

            $actions[] = Action::make('publish')
                ->label('Publish Report')
                ->form($options === [] ? [] : [
                    Forms\Components\Select::make('report_id')->label('Associated report')->options($options)->default(array_key_first($options)),
                ])
                ->action(function (array $data): void {
                    app(DemoActions::class)->publishEventReport($this->record, $data['report_id'] ?? null);
                    $this->recacheHeaderActions();
                    Notification::make()->title('Report published')->success()->send();
                });
        }

        return $actions;
    }
}
