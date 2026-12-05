@php
    $items = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'qty' => 100, 'uom' => 'PCS'],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-MED-AMOX-500-A', 'qty' => 50, 'uom' => 'PCS'],
        ['sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'batch' => 'NON-BATCH', 'qty' => 20, 'uom' => 'PCS'],
    ];
@endphp

<x-layouts.app title="Delivery Order: DO-202612-0001" activeMenu="outbound-shipping">
    <x-slot:subtitle>Ref: SO-202612-0010 | Customer: RSUP Cipto Mangunkusumo</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.shipping.index')">Back to Shipping</x-button>
        <x-button variant="secondary" :href="route('outbound.shipping.print', ['id' => 1])">Print Surat Jalan</x-button>
        <x-button x-data @click="$dispatch('open-modal', 'dispatch-do')">Dispatch Shipment</x-button>
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">DO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">DO-202612-0001</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Courier / Fleet</div>
            <div class="font-bold text-slate-800 mt-1">JNE Cargo</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Tracking Number</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">JNE-992817412</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="\App\Enums\OutboundStatus::PACKED" /></div>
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

        @foreach ($items as $item)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $item['name'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $item['sku'] }}</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $item['batch'] }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($item['qty']) }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $item['uom'] }}</td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="dispatch-do" title="Confirm Shipment Dispatch">
        <p class="text-sm text-slate-700">
            Dispatching <span class="font-mono font-bold text-brand-navy">DO-202612-0001</span> will permanently deduct <span class="font-mono font-bold">qty_on_hand</span> and release <span class="font-mono font-bold">qty_allocated</span> in the stock ledger.
        </p>
        <x-slot:footer>
            <x-button variant="secondary" @click="$dispatch('close-modal', 'dispatch-do')">Cancel</x-button>
            <x-button @click="$dispatch('close-modal', 'dispatch-do')">Confirm Dispatch</x-button>
        </x-slot:footer>
    </x-modal>
</x-layouts.app>
