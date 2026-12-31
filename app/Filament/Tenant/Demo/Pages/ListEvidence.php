<?php

namespace App\Filament\Tenant\Demo\Pages;

use App\Demo\DemoActions;
use App\Demo\DemoDataset;
use App\Demo\DemoQuery;
use App\Demo\DemoStateStore;
use App\Filament\Tenant\Demo\Concerns\HasDemoList;
use App\Filament\Tenant\Demo\DemoPage;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;

class ListEvidence extends DemoPage
{
    use HasDemoList;

    protected static ?string $slug = 'demo/evidence-artifacts';

    protected static ?string $navigationIcon = 'heroicon-o-paper-clip';

    protected static ?string $navigationLabel = 'Evidence Artifacts';

    protected static ?string $navigationGroup = 'Evidence';

    protected static ?int $navigationSort = 4;

    protected static bool $shouldRegisterNavigation = true;

    protected static string $view = 'filament.tenant.demo.evidence-index';

    protected static ?string $title = 'Evidence Artifacts';

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    protected function getHeaderActions(): array
    {
        $samples = [];
        foreach (app(DemoDataset::class)->sampleFiles() as $key => $sample) {
            $samples[$key] = $sample['file_name'];
        }

        return [
            Action::make('addSample')
                ->label('Add sample evidence')
                ->form([
                    Forms\Components\Select::make('sample_key')->label('Bundled document')->options($samples)->required()->searchable(),
                    Forms\Components\Select::make('link_type')->label('Link type')->options($this->linkTypes())->live(),
                    Forms\Components\Select::make('link_id')->label('Linked record')->options(fn (Forms\Get $get): array => $this->linkOptions($get('link_type')))->searchable(),
                    Forms\Components\TextInput::make('report_section_tag')->label('Report section tag')->visible(fn (Forms\Get $get): bool => $get('link_type') === 'report'),
                ])
                ->action(function (array $data): void {
                    $links = [];
                    if (! empty($data['link_type']) && ! empty($data['link_id'])) {
                        $links[] = [
                            'type' => $data['link_type'],
                            'id' => $data['link_id'],
                            'tag' => $data['report_section_tag'] ?? null,
                        ];
                    }
                    app(DemoActions::class)->addSampleEvidence($data['sample_key'], $links);
                    Notification::make()->title('Sample evidence added')->success()->send();
                }),
        ];
    }

    public function getRecords(): array
    {
        $state = app(DemoStateStore::class)->ensureInitialized();
        $records = [];
        foreach ($state['evidence'] as $evidence) {
            $evidence['linked_names'] = $this->linkedNames($state, $evidence);
            $records[] = $evidence;
        }

        $records = DemoQuery::filter($records, $this->search, ['file_name', 'linked_names', 'id']);

        return $this->paginateRecords($records);
    }

    public function downloadUrl(string $id): string
    {
        return url('/app/demo-files/evidence/'.$id.'/download');
    }

    private function linkedNames(array $state, array $evidence): string
    {
        $names = [];
        foreach ($evidence['links'] as $link) {
            $names[] = $this->labelFor($state, $link['type'], $link['id']);
        }

        return implode(', ', $names);
    }

    private function labelFor(array $state, string $type, string $id): string
    {
        return match ($type) {
            'event' => $state['events'][$id]['name'] ?? $id,
            'vendor' => $state['vendors'][$id]['name'] ?? $id,
            'report' => $state['reports'][$id]['title'] ?? $id,
            'procurement' => $state['procurement_artifacts'][$id]['name'] ?? $id,
            'waste_plan' => $state['waste_plans'][$id]['name'] ?? $id,
            'vendor_compliance' => $state['compliance_profiles'][$id]['name'] ?? $id,
            default => $id,
        };
    }

    private function linkTypes(): array
    {
        return [
            'event' => 'Event',
            'vendor' => 'Vendor',
            'vendor_compliance' => 'Vendor Compliance Profile',
            'procurement' => 'Procurement Artifact',
            'waste_plan' => 'Waste Plan',
            'report' => 'Report',
        ];
    }

    private function linkOptions(?string $type): array
    {
        if (! $type) {
            return [];
        }

        $state = app(DemoStateStore::class)->ensureInitialized();

        return match ($type) {
            'event' => collect($state['events'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'vendor' => collect($state['vendors'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'report' => collect($state['reports'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['title']])->all(),
            'procurement' => collect($state['procurement_artifacts'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'waste_plan' => collect($state['waste_plans'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            'vendor_compliance' => collect($state['compliance_profiles'])->mapWithKeys(fn (array $row): array => [$row['id'] => $row['name']])->all(),
            default => [],
        };
    }
}
