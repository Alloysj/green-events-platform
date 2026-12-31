<x-filament-panels::page>
    @include('filament.tenant.demo.partials.styles')
    @php($records = $this->getRecords())
    <div class="demo-toolbar">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search vendors">
        <select wire:model.live="statusFilter">
            <option value="">All vendors</option>
            <option value="approved">Approved</option>
            <option value="pending">Pending</option>
            <option value="expired">Expired</option>
            <option value="approaching">Approaching expiry</option>
            <option value="revoked">Revoked</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>
    <div class="demo-table-wrap">
        @if($records['total'] === 0)
            <div class="demo-empty">No vendors match the current search or filter.</div>
        @else
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Contact</th>
                        <th>Approval</th>
                        <th>Active</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records['items'] as $vendor)
                        <tr>
                            <td>{{ $vendor['name'] }}</td>
                            <td>{{ $vendor['category_name'] }}</td>
                            <td>{{ $vendor['contact_name'] }}<div class="demo-muted">{{ $vendor['email'] }}</div></td>
                            <td><x-filament::badge :color="$vendor['badge']['color']">{{ $vendor['badge']['label'] }}</x-filament::badge></td>
                            <td>{{ $vendor['is_active'] ? 'Yes' : 'No' }}</td>
                            <td>
                                <div class="demo-actions">
                                    <a href="{{ \App\Filament\Tenant\Demo\Pages\EditVendor::getUrl(['record' => $vendor['id']]) }}">Edit</a>
                                    <button type="button" wire:click="mountAction('approveVendor', { id: '{{ $vendor['id'] }}', renewal: false })">Approve</button>
                                    @if(in_array($vendor['badge']['key'], ['approved', 'approaching', 'expired'], true))
                                        <button type="button" wire:click="mountAction('approveVendor', { id: '{{ $vendor['id'] }}', renewal: true })">Reverify</button>
                                    @endif
                                    <button type="button" wire:click="revokeVendor('{{ $vendor['id'] }}')">Revoke</button>
                                    <button type="button" wire:click="deleteVendor('{{ $vendor['id'] }}')">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @include('filament.tenant.demo.partials.pager', ['records' => $records])
    <x-filament-actions::modals />
</x-filament-panels::page>
