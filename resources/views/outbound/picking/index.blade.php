@php
    $pickLists = [
        ['id' => 1, 'pick_number' => 'PCK-202612-0001', 'so_number' => 'SO-202612-0010', 'customer' => 'RSUP Cipto Mangunkusumo', 'assignee' => 'Agus Pratama', 'lines' => 3, 'status' => \App\Enums\PickListStatus::PENDING],
        ['id' => 2, 'pick_number' => 'PCK-202612-0002', 'so_number' => 'SO-202612-0011', 'customer' => 'Apotek Sehat Sentosa', 'assignee' => 'Agus Pratama', 'lines' => 2, 'status' => \App\Enums\PickListStatus::IN_PROGRESS],
        ['id' => 3, 'pick_number' => 'PCK-202611-0084', 'so_number' => 'SO-202611-0190', 'customer' => 'RSUP Cipto Mangunkusumo', 'assignee' => 'Agus Pratama', 'lines' => 5, 'status' => \App\Enums\PickListStatus::COMPLETED],
    ];
@endphp

<x-layouts.app title="Pick Lists" activeMenu="outbound-picking">
    <x-slot:subtitle>Guided picking tasks sorted by warehouse bin pick_sequence and FEFO expiry.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Pick List #</th>
                <th class="py-3.5 px-5">Sales Order</th>
                <th class="py-3.5 px-5">Customer</th>
                <th class="py-3.5 px-5">Assigned Operator</th>
                <th class="py-3.5 px-5 text-center">Pick Lines</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @foreach ($pickLists as $pck)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $pck['pick_number'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $pck['so_number'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $pck['customer'] }}</td>
                <td class="py-3.5 px-5">{{ $pck['assignee'] }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $pck['lines'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$pck['status']" /></td>
                <td class="py-3.5 px-5 text-right space-x-2">
                    <x-button variant="secondary" :href="route('outbound.picking.execute', ['id' => $pck['id']])">Desktop View</x-button>
                    <x-button :href="route('scanner.picking')">Scanner Mode</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
