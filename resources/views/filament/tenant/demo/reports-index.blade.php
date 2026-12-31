<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($records = $this->getRecords())
    <div class="demo-toolbar">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search reports">
        <select wire:model.live="statusFilter">
            <option value="">All statuses</option>
            <option value="draft">Draft</option>
            <option value="generated">Generated</option>
            <option value="published">Published</option>
        </select>
    </div>
    <div class="demo-table-wrap">
        @if($records['total'] === 0)
            <div class="demo-empty">No reports match the current search or filter.</div>
        @else
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Exports</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records['items'] as $report)
                        <tr>
                            <td>{{ $report['title'] }}</td>
                            <td>{{ $report['event_name'] }}</td>
                            <td><x-filament::badge>{{ ucfirst($report['status']) }}</x-filament::badge></td>
                            <td>{{ $report['exports_count'] }}</td>
                            <td>
                                <div class="demo-actions">
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditReport::getUrl(['record' => $report['id']]) }}">Edit</a>
                                    <a href="{{ url('/app/demo-files/reports/'.$report['id'].'/preview') }}" target="_blank">Preview</a>
                                    <a href="{{ url('/app/demo-files/reports/'.$report['id'].'/json') }}">JSON</a>
                                    <a href="{{ url('/app/demo-files/reports/'.$report['id'].'/pdf') }}">Sample PDF</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @include('filament.tenant.demo.partials.pager', ['records' => $records])
</x-filament-panels::page>
