<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($records = $this->getRecords())
    @php($labels = ['draft' => 'Draft', 'pending_approval' => 'Pending Approval', 'approved' => 'Approved', 'completed' => 'Completed', 'report_published' => 'Report Published'])
    <div class="demo-toolbar">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search events">
        <select wire:model.live="statusFilter">
            <option value="">All statuses</option>
            @foreach($labels as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="demo-table-wrap">
        @if($records['total'] === 0)
            <div class="demo-empty">No events match the current search or filter.</div>
        @else
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Risk approval</th>
                        <th>Updated</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records['items'] as $event)
                        <tr>
                            <td>{{ $event['name'] }}</td>
                            <td><x-filament::badge>{{ $labels[$event['status']] ?? $event['status'] }}</x-filament::badge></td>
                            <td>{{ $event['requires_risk_approval'] ? 'Required' : 'Not required' }}</td>
                            <td class="demo-muted">{{ \Illuminate\Support\Carbon::parse($event['updated_at'])->diffForHumans() }}</td>
                            <td>
                                <div class="demo-actions">
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\ViewEvent::getUrl(['record' => $event['id']]) }}">View</a>
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditEvent::getUrl(['record' => $event['id']]) }}">Edit</a>
                                    @if($event['status'] === 'draft')
                                        <button type="button" wire:click="requestApproval('{{ $event['id'] }}')">Request Approval</button>
                                    @endif
                                    @if($event['status'] === 'approved')
                                        <button type="button" wire:click="completeEvent('{{ $event['id'] }}')">Complete</button>
                                    @endif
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
