@php
    $transfers = [
        ['number' => 'TRF-202612-0001', 'type' => \App\Enums\TransferType::BIN_TO_BIN, 'from' => 'WH-JKT-01 (Z2-BUL-R01-B01)', 'to' => 'WH-JKT-01 (Z3-PIC-R01-B01)', 'items' => 2, 'status' => \App\Enums\TransferStatus::COMPLETED],
        ['number' => 'TRF-202612-0002', 'type' => \App\Enums\TransferType::INTER_WAREHOUSE, 'from' => 'WH-JKT-01', 'to' => 'WH-SBY-01', 'items' => 3, 'status' => \App\Enums\TransferStatus::IN_TRANSIT],
        ['number' => 'TRF-202612-0003', 'type' => \App\Enums\TransferType::BIN_TO_BIN, 'from' => 'WH-JKT-01 (Z2-BUL-R02-B01)', 'to' => 'WH-JKT-01 (Z3-PIC-R02-B02)', 'items' => 1, 'status' => \App\Enums\TransferStatus::DRAFT],
    ];
@endphp

<x-layouts.app title="Stock Transfers" activeMenu="transfers">
    <x-slot:subtitle>Move inventory between storage bins or across warehouse facilities.</x-slot:subtitle>

    <x-slot:actions>
        <x-button :href="route('inventory.transfers.create')">+ Create Transfer</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Transfer #</th>
                <th class="py-3.5 px-5">Type</th>
                <th class="py-3.5 px-5">Source</th>
                <th class="py-3.5 px-5">Destination</th>
                <th class="py-3.5 px-5 text-center">Items</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($transfers as $trf)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $trf['number'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$trf['type']" /></td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $trf['from'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $trf['to'] }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $trf['items'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$trf['status']" /></td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
