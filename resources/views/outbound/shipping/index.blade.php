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

        @forelse ($deliveryOrders as $do)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">
                    <a href="{{ route('outbound.shipping.show', $do) }}" class="hover:underline">{{ $do->do_number }}</a>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $do->salesOrder->so_number }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $do->salesOrder->customer_name }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-semibold text-slate-800">{{ $do->courier_name ?? '-' }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $do->tracking_number ?? '-' }}</div>
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$do->status" /></td>
                <td class="py-3.5 px-5 text-right space-x-2">
                    <x-button variant="secondary" :href="route('outbound.shipping.print', $do)">Surat Jalan</x-button>
                    <x-button :href="route('outbound.shipping.show', $do)">Detail</x-button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6"><x-empty-state title="No delivery orders" description="Delivery Orders are created automatically after packing." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
