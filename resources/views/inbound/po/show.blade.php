<x-layouts.app :title="'PO Detail: ' . $purchaseOrder->po_number" activeMenu="inbound-po">
    <x-slot:subtitle>Supplier: {{ $purchaseOrder->supplier->name }} | Destination: {{ $purchaseOrder->warehouse->code }}</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.po.index')">Back to List</x-button>
        @can('create', \App\Models\GoodsReceipt::class)
            <x-button :href="route('inbound.receipts.create')">Receive at Dock</x-button>
        @endcan
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">PO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">{{ $purchaseOrder->po_number }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Supplier</div>
            <div class="font-bold text-slate-800 mt-1">{{ $purchaseOrder->supplier->name }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Expected Date</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">{{ $purchaseOrder->expected_date?->toDateString() ?? '-' }}</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="$purchaseOrder->status" /></div>
        </div>
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5 text-right">Ordered Qty</th>
                <th class="py-3.5 px-5 text-right">Received Qty</th>
                <th class="py-3.5 px-5">Base UoM</th>
                <th class="py-3.5 px-5 text-right">Unit Cost</th>
            </tr>
        </x-slot:head>

        @foreach ($purchaseOrder->items as $line)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $line->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $line->product->sku }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format((float) $line->ordered_qty, 0) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format((float) $line->received_qty, 0) }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $line->product->base_uom }}</td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums">Rp {{ number_format((float) $line->unit_cost, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
