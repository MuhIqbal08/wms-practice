@php
    $items = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'policy' => 'FEFO', 'requested' => 100, 'allocated' => 100, 'picked' => 0, 'packed' => 0, 'batch' => 'LOT-MED-PARA-500-A (Exp: 2027-02-05)', 'bin' => 'Z3-PIC-R01-B01'],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'policy' => 'FEFO', 'requested' => 50, 'allocated' => 50, 'picked' => 0, 'packed' => 0, 'batch' => 'LOT-MED-AMOX-500-A (Exp: 2027-01-20)', 'bin' => 'Z3-PIC-R01-B02'],
        ['sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'policy' => 'FIFO', 'requested' => 20, 'allocated' => 20, 'picked' => 0, 'packed' => 0, 'batch' => 'NON-BATCH', 'bin' => 'Z2-BUL-R02-B02'],
    ];
@endphp

<x-layouts.app title="Sales Order: SO-202612-0010" activeMenu="outbound-orders">
    <x-slot:subtitle>Customer: RSUP Cipto Mangunkusumo | Warehouse: WH-JKT-01</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.orders.index')">Back to Orders</x-button>
        <x-button variant="danger" x-data @click="$dispatch('open-modal', 'cancel-so')">Cancel &amp; Deallocate</x-button>
        <x-button :href="route('outbound.picking.execute', ['id' => 1])">Open Pick List</x-button>
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">SO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">SO-202612-0010</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Customer</div>
            <div class="font-bold text-slate-800 mt-1">RSUP Cipto Mangunkusumo</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Requested Ship Date</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">2026-12-06</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="\App\Enums\OutboundStatus::ALLOCATED" /></div>
        </div>
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Allocated Batch &amp; Bin (FEFO/FIFO)</th>
                <th class="py-3.5 px-5 text-right">Requested</th>
                <th class="py-3.5 px-5 text-right">Allocated</th>
                <th class="py-3.5 px-5 text-right">Picked</th>
                <th class="py-3.5 px-5 text-right">Packed</th>
            </tr>
        </x-slot:head>

        @foreach ($items as $item)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $item['name'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $item['sku'] }} ({{ $item['policy'] }})</div>
                </td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-bold text-brand-navy">{{ $item['bin'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $item['batch'] }}</div>
                </td>
                <td class="py-3.5 px-5 text-right tabular-nums font-semibold">{{ number_format($item['requested']) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums font-bold text-teal-700">{{ number_format($item['allocated']) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format($item['picked']) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format($item['packed']) }}</td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="cancel-so" title="Cancel Sales Order &amp; Release Allocation">
        <p class="text-sm text-slate-700">
            Cancelling <span class="font-mono font-bold text-brand-navy">SO-202612-0010</span> will release all reserved quantities (<span class="font-mono font-bold">qty_allocated</span>) back into available stock.
        </p>
        <x-slot:footer>
            <x-button variant="secondary" @click="$dispatch('close-modal', 'cancel-so')">Keep Order</x-button>
            <x-button variant="danger" @click="$dispatch('close-modal', 'cancel-so')">Confirm Cancellation</x-button>
        </x-slot:footer>
    </x-modal>
</x-layouts.app>
