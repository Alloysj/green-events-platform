<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($report = $this->report())
    <p class="demo-muted">Status: {{ ucfirst($report['status']) }}. PDF downloads use a bundled sample marked “Illustrative demo report” and do not reflect newly edited content.</p>
    <form wire:submit="save" class="demo-stack">
        {{ $this->form }}
        <div>
            <x-filament::button type="submit">Save</x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
