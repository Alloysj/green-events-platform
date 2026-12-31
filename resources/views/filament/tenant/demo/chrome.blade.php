@if(\App\Demo\DemoMode::active())
    @include('filament.tenant.demo.partials.styles')
    <div style="display:flex; align-items:center; gap:0.75rem; margin-right:0.75rem;">
        <span class="demo-indicator">Demo · Fictional data</span>
        <form method="POST" action="{{ url('/app/demo-files/reset') }}" onsubmit="return confirm('Reset the demo and restore the original fictional dataset?');">
            @csrf
            <button type="submit" class="demo-reset">Reset demo</button>
        </form>
    </div>
@endif
