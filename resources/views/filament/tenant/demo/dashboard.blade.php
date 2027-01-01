<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($stats = $this->demoStats())
    @php($eventSegments = [
        ['key' => 'draft', 'label' => 'Draft', 'count' => $stats['events_by_status']['draft']],
        ['key' => 'pending', 'label' => 'Pending', 'count' => $stats['events_by_status']['pending_approval']],
        ['key' => 'approved', 'label' => 'Approved', 'count' => $stats['events_by_status']['approved']],
        ['key' => 'completed', 'label' => 'Completed', 'count' => $stats['events_by_status']['completed']],
        ['key' => 'published', 'label' => 'Published', 'count' => $stats['events_by_status']['report_published']],
    ])
    @php($vendorSegments = [
        ['key' => 'approved', 'label' => 'Approved', 'count' => $stats['vendor_summary']['approved']],
        ['key' => 'pending', 'label' => 'Pending', 'count' => $stats['vendor_summary']['pending']],
        ['key' => 'approaching', 'label' => 'Approaching expiry', 'count' => $stats['vendor_summary']['approaching']],
        ['key' => 'expired', 'label' => 'Expired', 'count' => $stats['vendor_summary']['expired']],
        ['key' => 'revoked', 'label' => 'Revoked', 'count' => $stats['vendor_summary']['revoked']],
    ])
    <div class="demo-dash">
        <div class="demo-dash-kpis">
            <article class="demo-dash-kpi">
                <div class="demo-dash-kpi-top">
                    <span class="demo-dash-kpi-label">Events</span>
                    <x-filament::icon icon="heroicon-o-calendar-days" class="demo-dash-kpi-icon" />
                </div>
                <div class="demo-dash-kpi-bottom">
                    <strong class="demo-dash-kpi-value">{{ $stats['event_total'] }}</strong>
                    <span class="demo-dash-pill demo-dash-pill--success">
                        {{ $stats['events_recent'] }} in last 30 days
                    </span>
                </div>
            </article>
            <article class="demo-dash-kpi">
                <div class="demo-dash-kpi-top">
                    <span class="demo-dash-kpi-label">Pending approval</span>
                    <x-filament::icon icon="heroicon-o-clipboard-document-check" class="demo-dash-kpi-icon" />
                </div>
                <div class="demo-dash-kpi-bottom">
                    <strong class="demo-dash-kpi-value {{ $stats['pending_approvals'] > 0 ? 'is-warning' : '' }}">{{ $stats['pending_approvals'] }}</strong>
                    <span class="demo-dash-pill {{ $stats['pending_approvals'] > 0 ? 'demo-dash-pill--warning' : 'demo-dash-pill--success' }}">
                        {{ $stats['pending_approvals'] > 0 ? 'Needs review' : 'Clear' }}
                    </span>
                </div>
            </article>
            <article class="demo-dash-kpi">
                <div class="demo-dash-kpi-top">
                    <span class="demo-dash-kpi-label">Evidence artifacts</span>
                    <x-filament::icon icon="heroicon-o-paper-clip" class="demo-dash-kpi-icon" />
                </div>
                <div class="demo-dash-kpi-bottom">
                    <strong class="demo-dash-kpi-value">{{ $stats['evidence_count'] }}</strong>
                    <span class="demo-dash-pill demo-dash-pill--success">
                        {{ $stats['evidence_this_week'] > 0 ? '+'.$stats['evidence_this_week'].' this week' : 'No new files' }}
                    </span>
                </div>
            </article>
            <article class="demo-dash-kpi">
                <div class="demo-dash-kpi-top">
                    <span class="demo-dash-kpi-label">Published reports</span>
                    <x-filament::icon icon="heroicon-o-document-text" class="demo-dash-kpi-icon" />
                </div>
                <div class="demo-dash-kpi-bottom">
                    <strong class="demo-dash-kpi-value">{{ $stats['published_reports'] }}</strong>
                    <span class="demo-dash-pill {{ $stats['generated_reports'] > 0 ? 'demo-dash-pill--warning' : 'demo-dash-pill--success' }}">
                        {{ $stats['generated_reports'] > 0 ? $stats['generated_reports'].' ready to publish' : 'Up to date' }}
                    </span>
                </div>
            </article>
        </div>

        <div class="demo-dash-split">
            <section class="demo-dash-panel">
                <h3>Events by status</h3>
                <div class="demo-dash-chips">
                    @foreach($eventSegments as $segment)
                        <span class="demo-dash-chip demo-dash-chip--{{ $segment['key'] }}">
                            {{ $segment['label'] }} <strong>{{ $segment['count'] }}</strong>
                        </span>
                    @endforeach
                </div>
                <div class="demo-dash-bar" role="img" aria-label="Event status breakdown">
                    @foreach($eventSegments as $segment)
                        @if($segment['count'] > 0)
                            <span class="demo-dash-bar-seg demo-dash-bar-seg--{{ $segment['key'] }}" style="flex-grow: {{ $segment['count'] }}"></span>
                        @endif
                    @endforeach
                </div>
            </section>
            <section class="demo-dash-panel">
                <h3>Vendor approvals</h3>
                <div class="demo-dash-chips">
                    @foreach($vendorSegments as $segment)
                        <span class="demo-dash-chip demo-dash-chip--{{ $segment['key'] }}">
                            {{ $segment['label'] }} <strong>{{ $segment['count'] }}</strong>
                        </span>
                    @endforeach
                </div>
                <div class="demo-dash-bar" role="img" aria-label="Vendor approval breakdown">
                    @foreach($vendorSegments as $segment)
                        @if($segment['count'] > 0)
                            <span class="demo-dash-bar-seg demo-dash-bar-seg--{{ $segment['key'] }}" style="flex-grow: {{ $segment['count'] }}"></span>
                        @endif
                    @endforeach
                </div>
            </section>
        </div>

        <section class="demo-dash-panel">
            <h3>Quick actions</h3>
            <div class="demo-dash-actions">
                <a class="demo-dash-btn demo-dash-btn--primary" href="{{ \App\Filament\Tenant\Demo\Pages\CreateEvent::getUrl() }}">
                    <x-filament::icon icon="heroicon-o-plus" class="demo-dash-btn-icon" />
                    Create an event
                </a>
                <a class="demo-dash-btn" href="{{ \App\Filament\Tenant\Demo\Pages\ListReports::getUrl() }}">
                    <x-filament::icon icon="heroicon-o-document-text" class="demo-dash-btn-icon" />
                    Open reports
                </a>
                <a class="demo-dash-btn" href="{{ \App\Filament\Tenant\Demo\Pages\ViewEvent::getUrl(['record' => 'evt-forum']) }}">
                    <x-filament::icon icon="heroicon-o-folder-open" class="demo-dash-btn-icon" />
                    Open Bank-2 Sustainability Forum
                </a>
            </div>
        </section>

        <section class="demo-dash-panel">
            <h3>Recent activity</h3>
            <div class="demo-dash-activity">
                @forelse($stats['activities'] as $activity)
                    @php($link = $this->activityLink($activity))
                    <div class="demo-dash-activity-row">
                        <span class="demo-dash-activity-icon is-{{ $this->activityTone($activity) }}">
                            <x-filament::icon :icon="$this->activityIcon($activity)" class="demo-dash-activity-svg" />
                        </span>
                        <div class="demo-dash-activity-copy">
                            <span>{{ $activity['summary'] }}</span>
                            <span class="demo-muted">· {{ \Illuminate\Support\Carbon::parse($activity['at'])->diffForHumans() }}</span>
                        </div>
                        @if($link)
                            <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                        @endif
                    </div>
                @empty
                    <p class="demo-muted">No recent activity yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-filament-panels::page>
