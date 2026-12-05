@php
    $deliveryOrders = [
        ['id' => 1, 'do_number' => 'DO-202612-0001', 'so_number' => 'SO-202612-0010', 'customer' => 'RSUP Cipto Mangunkusumo', 'courier' => 'JNE Cargo', 'tracking' => 'JNE-992817412', 'status' => \App\Enums\OutboundStatus::PACKED],
        ['id' => 2, 'do_number' => 'DO-202611-0088', 'so_number' => 'SO-202611-0190', 'customer' => 'RSUP Cipto Mangunkusumo', 'courier' => 'Internal Fleet', 'tracking' => 'FLT-JKT-04', 'status' => \App\Enums\OutboundStatus::SHIPPED],
    ];
@endphp

<x-layouts.app title="Shipping &amp; Delivery Orders" activeMenu="outbound-shipping">
    <x-slot:subtitle>Dispatch packed orders, assign carrier tracking, and print Surat Jalan.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">DO Number</th>
                <th class="py-3.5 px-5">Sales Order</th>
                <th class="py-3.5 px-5">Customer</th>
                <th class="py-3.5 px-5">Courier / Tracking</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
        </x-slot:head>

        @foreach ($deliveryOrders as $do)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">
                    <a href="{{ route('outbound.shipping.show', ['id' => $do['id']]) }}" class="hover:underline">{{ $do['do_number'] }}</a>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $do['so_number'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $do['customer'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-semibold text-slate-800">{{ $do['courier'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $do['tracking'] }}</div>
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$do['status']" /></td>
                <td class="py-3.5 px-5 text-right space-x-2">
                    <x-button variant="secondary" :href="route('outbound.shipping.print', ['id' => $do['id']])">Surat Jalan</x-button>
                    <x-button :href="route('outbound.shipping.show', ['id' => $do['id']])">Detail</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
