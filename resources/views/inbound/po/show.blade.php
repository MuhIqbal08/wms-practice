@php
    $lines = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'ordered' => 1000, 'received' => 0, 'uom' => 'PCS', 'cost' => 1200],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'ordered' => 500, 'received' => 0, 'uom' => 'PCS', 'cost' => 2500],
        ['sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'ordered' => 600, 'received' => 0, 'uom' => 'PCS', 'cost' => 12000],
    ];
@endphp

<x-layouts.app title="PO Detail: PO-202612-0001" activeMenu="inbound-po">
    <x-slot:subtitle>Supplier: PT Kimia Farma Trading | Destination: WH-JKT-01</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.po.index')">Back to List</x-button>
        <x-button :href="route('inbound.receipts.create')">Receive at Dock</x-button>
    </x-slot:actions>

    <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">PO Number</div>
            <div class="font-mono font-bold text-brand-navy mt-1">PO-202612-0001</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Supplier</div>
            <div class="font-bold text-slate-800 mt-1">PT Kimia Farma Trading</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Expected Date</div>
            <div class="font-mono font-semibold text-slate-800 mt-1">2026-12-06</div>
        </div>
        <div>
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status</div>
            <div class="mt-1"><x-status-badge :status="\App\Enums\InboundStatus::SCHEDULED" /></div>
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

        @foreach ($lines as $line)
            <tr>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-brand-navy">{{ $line['name'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $line['sku'] }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($line['ordered']) }}</td>
                <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format($line['received']) }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $line['uom'] }}</td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums">Rp {{ number_format($line['cost'], 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
