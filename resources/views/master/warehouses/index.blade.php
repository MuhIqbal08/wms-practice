<x-layouts.app title="Warehouses" activeMenu="warehouses">
    <x-slot:subtitle>Manage physical warehouse facilities and location capacity.</x-slot:subtitle>

    <x-slot:actions>
        @can('warehouse.create')
            <x-button x-data @click="$dispatch('open-modal', 'create-warehouse')">
                + Add Warehouse
            </x-button>
        @endcan
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Code</th>
                <th class="py-3.5 px-5">Warehouse Name</th>
                <th class="py-3.5 px-5">City</th>
                <th class="py-3.5 px-5 text-center">Zones / Bins</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($warehouses as $wh)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $wh->code }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $wh->name }}</td>
                <td class="py-3.5 px-5">{{ $wh->city ?? '-' }}</td>
                <td class="py-3.5 px-5 text-center tabular-nums">
                    <span class="font-semibold">{{ $wh->zones_count }}</span> Z /
                    <span class="font-semibold">{{ $wh->bins_count }}</span> B
                </td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$wh->is_active ? 'APPROVED' : 'REJECTED'" />
                </td>
                <td class="py-3.5 px-5 text-right">
                    <x-button variant="secondary" :href="route('master.warehouses.show', $wh)">
                        Inspect Hierarchy
                    </x-button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <x-empty-state title="No warehouses assigned" description="Contact an administrator to assign warehouses to your account." />
                </td>
            </tr>
        @endforelse
    </x-data-table>

    @can('warehouse.create')
        <x-modal name="create-warehouse" title="Register New Warehouse">
            <form action="{{ route('master.warehouses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="code" label="Warehouse Code" placeholder="WH-BDG-01" required />
                    <x-form-input name="city" label="City" placeholder="Bandung" />
                </div>
                <x-form-input name="name" label="Warehouse Name" placeholder="Bandung West Distribution Hub" required />
                <x-form-input name="address" label="Street Address" placeholder="Jl. Soekarno Hatta No. 120" />
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="$dispatch('close-modal', 'create-warehouse')">Cancel</x-button>
                    <x-button type="submit">Save Warehouse</x-button>
                </div>
            </form>
        </x-modal>
    @endcan
</x-layouts.app>
