<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;

class EditEvidence extends DemoPage
{
    protected static ?string $slug = 'demo/evidence-artifacts/{record}/edit';

    protected static string $view = 'filament.tenant.demo.form';

    protected static ?string $title = 'Edit evidence links';

    public string $record;

    public ?array $data = [];

    public function mount(?string $record = null): void
    {
        $this->record = (string) ($record ?: request()->route('record'));
        parent::mount();
        $evidence = app(DemoStateStore::class)->require('evidence', $this->record);
        $links = [];
        foreach ($evidence['links'] as $link) {
            $links[] = [
                'linkable_type' => $link['type'],
                'linkable_id' => $link['id'],
                'report_section_tag' => $link['tag'] ?? null,
            ];
        }
        $this->form->fill(['links' => $links]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Repeater::make('links')
                ->schema([
                    Forms\Components\Select::make('linkable_type')
                        ->label('Link Type')
                        ->options([
                            'event' => 'Event',
                            'vendor' => 'Vendor',
                            'vendor_compliance' => 'Vendor Compliance Profile',
                            'procurement' => 'Procurement Artifact',
                            'waste_plan' => 'Waste Plan',
                            'report' => 'Report',
                        ])
                        ->required()
                        ->live(),
                    Forms\Components\Select::make('linkable_id')
                        ->label('Linked Record')
                        ->options(fn (Get $get): array => $this->optionsFor($get('linkable_type')))
                        ->required()
                        ->searchable(),
                    Forms\Components\TextInput::make('report_section_tag')
                        ->label('Report Section Tag')
                        ->visible(fn (Get $get): bool => $get('linkable_type') === 'report'),
                ])
                ->columns(2)
                ->defaultItems(0),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        app(DemoActions::class)->updateEvidence($this->record, $state['links'] ?? []);
        Notification::make()->title('Evidence links updated')->success()->send();
        $this->redirect(ListEvidence::getUrl());
    }

    private function optionsFor(?string $type): array
    {
        if (! $type) {
            return [];
        }

        $state = app(DemoStateStore::class)->ensureInitialized();

        return match ($type) {
            'event' => collect($state['events'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name'].' ('.$row['id'].')'])->all(),
            'vendor' => collect($state['vendors'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'report' => collect($state['reports'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['title']])->all(),
            'procurement' => collect($state['procurement_artifacts'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'waste_plan' => collect($state['waste_plans'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'vendor_compliance' => collect($state['compliance_profiles'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            default => [],
        };
    }
}
