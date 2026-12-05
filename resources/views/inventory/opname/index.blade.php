@php
    $opnames = [
        ['id' => 1, 'number' => 'OPN-202612-0001', 'warehouse' => 'WH-JKT-01', 'zone' => 'Z3-PIC (Pick Face)', 'date' => '2026-12-05', 'bins_frozen' => 6, 'status' => \App\Enums\OpnameStatus::COUNTING],
        ['id' => 2, 'number' => 'OPN-202612-0002', 'warehouse' => 'WH-JKT-01', 'zone' => 'Z2-BUL (Bulk Storage)', 'date' => '2026-12-08', 'bins_frozen' => 0, 'status' => \App\Enums\OpnameStatus::DRAFT],
        ['id' => 3, 'number' => 'OPN-202611-0014', 'warehouse' => 'WH-SBY-01', 'zone' => 'All Zones', 'date' => '2026-11-28', 'bins_frozen' => 0, 'status' => \App\Enums\OpnameStatus::COMPLETED],
    ];
@endphp

<x-layouts.app title="Stock Opname &amp; Cycle Count" activeMenu="opnames">
    <x-slot:subtitle>Schedule physical inventory counts, freeze target bins, and review blind count variances.</x-slot:subtitle>

    <x-slot:actions>
        <x-button x-data @click="$dispatch('open-modal', 'create-opname')">+ New Opname Session</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Opname #</th>
                <th class="py-3.5 px-5">Warehouse</th>
                <th class="py-3.5 px-5">Target Zone</th>
                <th class="py-3.5 px-5">Scheduled Date</th>
                <th class="py-3.5 px-5 text-center">Frozen Bins</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @foreach ($opnames as $opn)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $opn['number'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $opn['warehouse'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $opn['zone'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $opn['date'] }}</td>
                <td class="py-3.5 px-5 text-center font-mono font-bold {{ $opn['bins_frozen'] > 0 ? 'text-rose-700' : 'text-slate-500' }}">
                    {{ $opn['bins_frozen'] }}
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$opn['status']" /></td>
                <td class="py-3.5 px-5 text-right">
                    <x-button :href="route('inventory.opname.count', ['id' => $opn['id']])">Blind Count UI</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="create-opname" title="Create Stock Opname Session">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <x-form-select
                name="warehouse_id"
                label="Warehouse"
                :options="['1' => 'WH-JKT-01 - Jakarta Central Hub', '2' => 'WH-SBY-01 - Surabaya East Hub']"
                selected="1"
                required
            />
            <x-form-select
                name="zone_id"
                label="Target Zone (Optional)"
                :options="['3' => 'Z3-PIC - Pick Face', '2' => 'Z2-BUL - Bulk Storage']"
            />
            <x-form-input name="scheduled_date" type="date" label="Scheduled Date" value="2026-12-08" required />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'create-opname')">Cancel</x-button>
                <x-button type="submit">Create Session</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
