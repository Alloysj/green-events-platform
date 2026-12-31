<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($event = $this->event())
    @php($related = $this->related())
    @php($actions = app(\App\Demo\DemoActions::class))
    <div class="demo-stack">
        <div class="demo-card">
            <div class="label">Status</div>
            <div class="value" style="font-size:1.1rem">{{ $actions->statusLabel($event['status']) }}</div>
            <p class="demo-muted">Risk/Compliance approval: {{ $event['requires_risk_approval'] ? 'Required' : 'Not required' }}</p>
        </div>
        <div class="demo-card">
            <h3>Approvals</h3>
            @forelse($related['approvals'] as $approval)
                <p>{{ $actions->approvalLabel($approval['type']) }} — {{ ucfirst($approval['status']) }}
                    @if($approval['notes']) <span class="demo-muted">({{ $approval['notes'] }})</span> @endif
                </p>
            @empty
                <p class="demo-muted">No approval requests yet.</p>
            @endforelse
        </div>
        <div class="demo-card">
            <h3>Status history</h3>
            @foreach($related['history'] as $history)
                <p>{{ $history['from_status'] ? $actions->statusLabel($history['from_status']) : '—' }} → {{ $actions->statusLabel($history['to_status']) }} · {{ \Illuminate\Support\Carbon::parse($history['changed_at'])->toDayDateTimeString() }}</p>
            @endforeach
        </div>
        <div class="demo-card">
            <h3>Linked evidence</h3>
            @forelse($related['evidence'] as $evidence)
                <p><a href="{{ url('/app/demo-files/evidence/'.$evidence['id'].'/download') }}">{{ $evidence['file_name'] }}</a></p>
            @empty
                <p class="demo-muted">No evidence linked to this event.</p>
            @endforelse
        </div>
        <div class="demo-card">
            <h3>Reports</h3>
            @forelse($related['reports'] as $report)
                <p>
                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditReport::getUrl(['record' => $report['id']]) }}">{{ $report['title'] }}</a>
                    · {{ $actions->statusLabel($report['status']) }}
                </p>
            @empty
                <p class="demo-muted">No reports associated yet.</p>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
