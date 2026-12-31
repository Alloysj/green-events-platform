<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($records = $this->getRecords())
    <div class="demo-toolbar">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search evidence">
    </div>
    <p class="demo-muted">Uploads are simulated with bundled fictional documents. Arbitrary file upload is not available in this prototype.</p>
    <div class="demo-table-wrap">
        @if($records['total'] === 0)
            <div class="demo-empty">No evidence records match the current search.</div>
        @else
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Size</th>
                        <th>Linked records</th>
                        <th>Added</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records['items'] as $evidence)
                        <tr>
                            <td>{{ $evidence['file_name'] }}</td>
                            <td>{{ number_format(($evidence['file_size'] ?? 0) / 1024, 1) }} KB</td>
                            <td>{{ $evidence['linked_names'] ?: '—' }}</td>
                            <td class="demo-muted">{{ \Illuminate\Support\Carbon::parse($evidence['created_at'])->toFormattedDateString() }}</td>
                            <td>
                                <div class="demo-actions">
                                    <a href="{{ $this->downloadUrl($evidence['id']) }}">Download</a>
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditEvidence::getUrl(['record' => $evidence['id']]) }}">Edit links</a>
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
