<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($records = $this->getRecords())
    <div class="demo-toolbar">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search categories">
    </div>
    <div class="demo-table-wrap">
        @if($records['total'] === 0)
            <div class="demo-empty">No categories match the current search.</div>
        @else
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Vendors</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records['items'] as $category)
                        <tr>
                            <td>{{ $category['name'] }}<div class="demo-muted">{{ $category['description'] }}</div></td>
                            <td>{{ $category['slug'] }}</td>
                            <td>{{ $category['vendors_count'] }}</td>
                            <td>
                                <div class="demo-actions">
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditVendorCategory::getUrl(['record' => $category['id']]) }}">Edit</a>
                                    <button type="button" wire:click="deleteCategory('{{ $category['id'] }}')">Delete</button>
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
