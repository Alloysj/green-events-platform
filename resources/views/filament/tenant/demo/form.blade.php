<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    <form wire:submit="save" class="demo-stack">
        {{ $this->form }}
        <div>
            <x-filament::button type="submit">Save</x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
