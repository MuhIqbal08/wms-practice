<x-layouts.app :title="'Delivery Order: ' . $deliveryOrder->do_number" activeMenu="outbound-shipping">
    <x-slot:subtitle>Ref: {{ $deliveryOrder->salesOrder->so_number }} | Customer: {{ $deliveryOrder->salesOrder->customer_name }}</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.shipping.index')">Back to Shipping</x-button>
        <x-button variant="secondary" :href="route('outbound.shipping.print', $deliveryOrder)">Print Surat Jalan</x-button>
        @if ($deliveryOrder->status !== 'SHIPPED')
            @can('dispatch', $deliveryOrder)
                <x-button x-data @click="$dispatch('open-modal', 'dispatch-do')">Dispatch Shipment</x-button>
            @endcan
        @endif
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">DO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">{{ $deliveryOrder->do_number }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Courier / Fleet</div>
            <div class="font-bold text-slate-800 mt-1">{{ $deliveryOrder->courier_name ?? '-' }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Tracking Number</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">{{ $deliveryOrder->tracking_number ?? '-' }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="$deliveryOrder->status" /></div>
        </div>
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Batch Number</th>
                <th class="py-3.5 px-5 text-right">Shipped Qty</th>
                <th class="py-3.5 px-5">UoM</th>
            </tr>
        </x-slot:head>

        @foreach ($deliveryOrder->salesOrder->pickLists->flatMap->items as $item)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $item->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $item->product->sku }}</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $item->batch?->batch_number ?? 'NON-BATCH' }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format((float) $item->qty_picked, 0) }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $item->product->base_uom }}</td>
            </tr>
        @endforeach
    </x-data-table>

    @if ($deliveryOrder->status !== 'SHIPPED')
        @can('dispatch', $deliveryOrder)
            <x-modal name="dispatch-do" title="Confirm Shipment Dispatch">
                <form action="{{ route('outbound.shipping.dispatch', $deliveryOrder) }}" method="POST" class="space-y-4">
                    @csrf
                    <p class="text-sm text-slate-700">
                        Dispatching <span class="font-mono font-bold text-brand-navy">{{ $deliveryOrder->do_number }}</span> will permanently deduct <span class="font-mono font-bold">qty_on_hand</span> and release <span class="font-mono font-bold">qty_allocated</span> in the stock ledger.
                    </p>
                    <x-form-input name="courier_name" label="Courier Name" :value="$deliveryOrder->courier_name ?? ''" />
                    <x-form-input name="tracking_number" label="Tracking Number" :value="$deliveryOrder->tracking_number ?? ''" />
                    <div class="flex justify-end gap-2 pt-2">
                        <x-button variant="secondary" @click="$dispatch('close-modal', 'dispatch-do')">Cancel</x-button>
                        <x-button type="submit">Confirm Dispatch</x-button>
                    </div>
                </form>
            </x-modal>
        @endcan
    @endif
</x-layouts.app>
