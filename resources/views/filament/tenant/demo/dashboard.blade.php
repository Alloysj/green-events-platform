<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($stats = $this->demoStats())
    <div class="demo-stack">
        <div class="demo-grid">
            <div class="demo-card"><div class="label">Events</div><div class="value">{{ $stats['event_total'] }}</div></div>
            <div class="demo-card"><div class="label">Pending approval</div><div class="value">{{ $stats['pending_approvals'] }}</div></div>
            <div class="demo-card"><div class="label">Evidence artifacts</div><div class="value">{{ $stats['evidence_count'] }}</div></div>
            <div class="demo-card"><div class="label">Published reports</div><div class="value">{{ $stats['published_reports'] }}</div></div>
        </div>
        <div class="demo-card">
            <h3>Events by status</h3>
            <p>Draft {{ $stats['events_by_status']['draft'] }} · Pending {{ $stats['events_by_status']['pending_approval'] }} · Approved {{ $stats['events_by_status']['approved'] }} · Completed {{ $stats['events_by_status']['completed'] }} · Published {{ $stats['events_by_status']['report_published'] }}</p>
        </div>
        <div class="demo-card">
            <h3>Vendor approvals</h3>
            <p>Approved {{ $stats['vendor_summary']['approved'] }} · Pending {{ $stats['vendor_summary']['pending'] }} · Approaching expiry {{ $stats['vendor_summary']['approaching'] }} · Expired {{ $stats['vendor_summary']['expired'] }} · Revoked {{ $stats['vendor_summary']['revoked'] }}</p>
        </div>
        <div class="demo-card">
            <h3>Quick actions</h3>
            <p>
                <a href="{{ \App\Filament\Tenant\Demo\Pages\CreateEvent::getUrl() }}">Create an event</a>
                ·
                <a href="{{ \App\Filament\Tenant\Demo\Pages\ListReports::getUrl() }}">Open reports</a>
                ·
                <a href="{{ \App\Filament\Tenant\Demo\Pages\ViewEvent::getUrl(['record' => 'evt-forum']) }}">Open Bank-2 Sustainability Forum</a>
            </p>
        </div>
        <div class="demo-card">
            <h3>Recent activity</h3>
            @foreach($stats['activities'] as $activity)
                <p>
                    {{ $activity['summary'] }}
                    <span class="demo-muted">· {{ \Illuminate\Support\Carbon::parse($activity['at'])->diffForHumans() }}</span>
                    @if($activity['subject_type'] === 'event')
                        · <a href="{{ \App\Filament\Tenant\Demo\Pages\ViewEvent::getUrl(['record' => $activity['subject_id']]) }}">View event</a>
                    @elseif($activity['subject_type'] === 'vendor')
                        · <a href="{{ \App\Filament\Tenant\Demo\Pages\EditVendor::getUrl(['record' => $activity['subject_id']]) }}">View vendor</a>
                    @elseif($activity['subject_type'] === 'report')
                        · <a href="{{ \App\Filament\Tenant\Demo\Pages\EditReport::getUrl(['record' => $activity['subject_id']]) }}">View report</a>
                    @elseif($activity['subject_type'] === 'evidence')
                        · <a href="{{ \App\Filament\Tenant\Demo\Pages\ListEvidence::getUrl() }}">Evidence locker</a>
                    @endif
                </p>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
