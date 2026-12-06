<x-layouts.app :title="'Sales Order: ' . $salesOrder->so_number" activeMenu="outbound-orders">
    <x-slot:subtitle>Customer: {{ $salesOrder->customer_name }} | Warehouse: {{ $salesOrder->warehouse->code }}</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.orders.index')">Back to Orders</x-button>
        @can('cancel', $salesOrder)
            <x-button variant="danger" x-data @click="$dispatch('open-modal', 'cancel-so')">Cancel &amp; Deallocate</x-button>
        @endcan
        @if ($salesOrder->pickLists->isNotEmpty())
            <x-button :href="route('outbound.picking.execute', $salesOrder->pickLists->first())">Open Pick List</x-button>
        @endif
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">SO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">{{ $salesOrder->so_number }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Customer</div>
            <div class="font-bold text-slate-800 mt-1">{{ $salesOrder->customer_name }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Requested Ship Date</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">{{ $salesOrder->requested_ship_date->toDateString() }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="$salesOrder->status" /></div>
        </div>
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Policy</th>
                <th class="py-3.5 px-5 text-right">Requested</th>
                <th class="py-3.5 px-5 text-right">Allocated</th>
                <th class="py-3.5 px-5 text-right">Picked</th>
                <th class="py-3.5 px-5 text-right">Packed</th>
            </tr>
        </x-slot:head>

        @foreach ($salesOrder->items as $item)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $item->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $item->product->sku }}</div>
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$item->product->rotation_method" /></td>
                <td class="py-3.5 px-5 text-right tabular-nums font-semibold">{{ number_format((float) $item->requested_qty, 0) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums font-bold text-teal-700">{{ number_format((float) $item->allocated_qty, 0) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format((float) $item->picked_qty, 0) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format((float) $item->packed_qty, 0) }}</td>
            </tr>
        @endforeach
    </x-data-table>

    @can('cancel', $salesOrder)
        <x-modal name="cancel-so" title="Cancel Sales Order &amp; Release Allocation">
            <p class="text-sm text-slate-700">
                Cancelling <span class="font-mono font-bold text-brand-navy">{{ $salesOrder->so_number }}</span> will release all reserved quantities (<span class="font-mono font-bold">qty_allocated</span>) back into available stock.
            </p>
            <x-slot:footer>
                <x-button variant="secondary" @click="$dispatch('close-modal', 'cancel-so')">Keep Order</x-button>
                <form action="{{ route('outbound.orders.cancel', $salesOrder) }}" method="POST">
                    @csrf
                    <x-button type="submit" variant="danger">Confirm Cancellation</x-button>
                </form>
            </x-slot:footer>
        </x-modal>
    @endcan
</x-layouts.app>
