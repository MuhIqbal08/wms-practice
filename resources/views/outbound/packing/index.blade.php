@php
    $packingOrders = [
        ['id' => 1, 'so_number' => 'SO-202612-0010', 'customer' => 'RSUP Cipto Mangunkusumo', 'picked_items' => '3 / 3', 'packages' => 0, 'status' => \App\Enums\OutboundStatus::PICKED],
        ['id' => 2, 'so_number' => 'SO-202612-0011', 'customer' => 'Apotek Sehat Sentosa', 'picked_items' => '2 / 2', 'packages' => 1, 'status' => \App\Enums\OutboundStatus::PACKING],
        ['id' => 3, 'so_number' => 'SO-202611-0190', 'customer' => 'RSUP Cipto Mangunkusumo', 'picked_items' => '5 / 5', 'packages' => 2, 'status' => \App\Enums\OutboundStatus::PACKED],
    ];
@endphp

<x-layouts.app title="Packing &amp; Verification" activeMenu="outbound-packing">
    <x-slot:subtitle>Verify picked items at the packing station and generate shipping packages.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SO Number</th>
                <th class="py-3.5 px-5">Customer</th>
                <th class="py-3.5 px-5 text-center">Picked Lines</th>
                <th class="py-3.5 px-5 text-center">Packages (Koli)</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @foreach ($packingOrders as $ord)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $ord['so_number'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $ord['customer'] }}</td>
                <td class="py-3.5 px-5 text-center font-mono font-bold">{{ $ord['picked_items'] }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $ord['packages'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$ord['status']" /></td>
                <td class="py-3.5 px-5 text-right">
                    <x-button :href="route('outbound.packing.pack', ['id' => $ord['id']])">Pack Order</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
