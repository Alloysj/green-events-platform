<div class="demo-pager">
    <span class="demo-muted">{{ $records['total'] }} records</span>
    <x-filament::button size="sm" color="gray" wire:click="gotoPage({{ max(1, $records['page'] - 1) }})" :disabled="$records['page'] <= 1">Previous</x-filament::button>
    <span>Page {{ $records['page'] }} of {{ $records['pages'] }}</span>
    <x-filament::button size="sm" color="gray" wire:click="gotoPage({{ min($records['pages'], $records['page'] + 1) }})" :disabled="$records['page'] >= $records['pages']">Next</x-filament::button>
</div>
