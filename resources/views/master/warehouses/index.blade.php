@php
    $warehouses = [
        ['id' => 1, 'code' => 'WH-JKT-01', 'name' => 'Jakarta Central Distribution Hub', 'city' => 'Jakarta Timur', 'zones' => 5, 'racks' => 10, 'bins' => 30, 'utilization' => 74, 'status' => 'ACTIVE'],
        ['id' => 2, 'code' => 'WH-SBY-01', 'name' => 'Surabaya East Logistics Hub', 'city' => 'Surabaya', 'zones' => 5, 'racks' => 10, 'bins' => 30, 'utilization' => 52, 'status' => 'ACTIVE'],
    ];
@endphp

<x-layouts.app title="Warehouses" activeMenu="warehouses">
    <x-slot:subtitle>Manage physical warehouse facilities and location capacity.</x-slot:subtitle>

    <x-slot:actions>
        <x-button x-data @click="$dispatch('open-modal', 'create-warehouse')">
            + Add Warehouse
        </x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Code</th>
                <th class="py-3.5 px-5">Warehouse Name</th>
                <th class="py-3.5 px-5">City</th>
                <th class="py-3.5 px-5 text-center">Zones / Racks / Bins</th>
                <th class="py-3.5 px-5">Utilization</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
        </x-slot:head>

        @foreach ($warehouses as $wh)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $wh['code'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $wh['name'] }}</td>
                <td class="py-3.5 px-5">{{ $wh['city'] }}</td>
                <td class="py-3.5 px-5 text-center tabular-nums">
                    <span class="font-semibold">{{ $wh['zones'] }}</span> Z /
                    <span class="font-semibold">{{ $wh['racks'] }}</span> R /
                    <span class="font-semibold">{{ $wh['bins'] }}</span> B
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-24 h-2 rounded-full bg-input-surface overflow-hidden">
                            <div class="h-full bg-brand-navy rounded-full" style="width: {{ $wh['utilization'] }}%"></div>
                        </div>
                        <span class="text-xs font-bold tabular-nums text-slate-700">{{ $wh['utilization'] }}%</span>
                    </div>
                </td>
                <td class="py-3.5 px-5">
                    <x-status-badge status="APPROVED" />
                </td>
                <td class="py-3.5 px-5 text-right">
                    <x-button variant="secondary" :href="route('master.warehouses.show', ['id' => $wh['id']])">
                        Inspect Hierarchy
                    </x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="create-warehouse" title="Register New Warehouse">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="code" label="Warehouse Code" placeholder="WH-BDG-01" required />
                <x-form-input name="city" label="City" placeholder="Bandung" required />
            </div>
            <x-form-input name="name" label="Warehouse Name" placeholder="Bandung West Distribution Hub" required />
            <x-form-input name="address" label="Street Address" placeholder="Jl. Soekarno Hatta No. 120" />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'create-warehouse')">Cancel</x-button>
                <x-button type="submit">Save Warehouse</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
