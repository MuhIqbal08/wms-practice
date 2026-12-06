<x-layouts.app title="Pick Lists" activeMenu="outbound-picking">
    <x-slot:subtitle>Guided picking tasks sorted by warehouse bin pick_sequence and FEFO expiry.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Pick List #</th>
                <th class="py-3.5 px-5">Sales Order</th>
                <th class="py-3.5 px-5">Customer</th>
                <th class="py-3.5 px-5 text-center">Pick Lines</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @forelse ($pickLists as $pck)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $pck->pick_number }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $pck->salesOrder->so_number }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $pck->salesOrder->customer_name }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $pck->items_count }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$pck->status" /></td>
                <td class="py-3.5 px-5 text-right space-x-2">
                    <x-button variant="secondary" :href="route('outbound.picking.execute', $pck)">Execute Picking</x-button>
                    <x-button :href="route('scanner.picking')">Scanner Mode</x-button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6"><x-empty-state title="No pick lists" description="Pick lists are automatically generated when Sales Orders are allocated." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
