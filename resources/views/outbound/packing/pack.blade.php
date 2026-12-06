<x-layouts.app :title="'Pack Order: ' . $salesOrder->so_number" activeMenu="outbound-packing">
    <x-slot:subtitle>Customer: {{ $salesOrder->customer_name }} | Verify quantities and generate Delivery Order.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.packing.index')">Back to Packing Queue</x-button>
    </x-slot:actions>

    <form action="{{ route('outbound.packing.store', $salesOrder) }}" method="POST" class="space-y-6">
        @csrf

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">SKU / Product</th>
                    <th class="py-3.5 px-5 text-right">Picked Qty</th>
                    <th class="py-3.5 px-5">Verification</th>
                </tr>
            </x-slot:head>

            @foreach ($salesOrder->items as $item)
                <tr>
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-brand-navy">{{ $item->product->name }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $item->product->sku }}</div>
                    </td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-bold text-teal-700">{{ number_format((float) $item->picked_qty, 0) }}</td>
                    <td class="py-3.5 px-5"><x-status-badge status="PASSED" /></td>
                </tr>
            @endforeach
        </x-data-table>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Carrier &amp; Package Details
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-input name="courier_name" label="Courier / Fleet Name" placeholder="JNE Cargo / Internal Fleet" />
                <x-form-input name="tracking_number" label="Tracking / Resi Number" placeholder="JNE-992817412" />
                <x-form-input name="notes" label="Packing Notes" placeholder="1 Koli sealed..." />
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('outbound.packing.index')">Cancel</x-button>
            <x-button type="submit">Complete Packing &amp; Issue DO</x-button>
        </div>
    </form>
</x-layouts.app>
