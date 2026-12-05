@php
    $pickLines = [
        ['seq' => 130, 'bin' => 'Z3-PIC-R01-B01', 'sku' => 'MED-PARA-500', 'product' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'exp' => '2027-02-05', 'to_pick' => 100, 'picked' => 100],
        ['seq' => 140, 'bin' => 'Z3-PIC-R01-B02', 'sku' => 'MED-AMOX-500', 'product' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-MED-AMOX-500-A', 'exp' => '2027-01-20', 'to_pick' => 50, 'picked' => 0],
        ['seq' => 210, 'bin' => 'Z2-BUL-R02-B02', 'sku' => 'PKG-BOX-M', 'product' => 'Corrugated Shipping Box Medium', 'batch' => 'NON-BATCH', 'exp' => '-', 'to_pick' => 20, 'picked' => 0],
    ];
@endphp

<x-layouts.app title="Execute Pick List: PCK-202612-0001" activeMenu="outbound-picking">
    <x-slot:subtitle>Route ordered by <span class="font-mono font-bold">bins.pick_sequence ASC</span> and FEFO expiry.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.picking.index')">Back to Pick Lists</x-button>
        <x-button :href="route('scanner.picking')">Switch to Handheld Scanner</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5 text-center">Route Seq</th>
                <th class="py-3.5 px-5">Bin Location</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">FEFO Batch &amp; Expiry</th>
                <th class="py-3.5 px-5 text-right">Qty to Pick</th>
                <th class="py-3.5 px-5 text-right">Qty Picked</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($pickLines as $line)
            <tr>
                <td class="py-3.5 px-5 text-center font-mono font-bold text-slate-600">#{{ $line['seq'] }}</td>
                <td class="py-3.5 px-5 font-mono font-extrabold text-brand-navy">{{ $line['bin'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $line['product'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $line['sku'] }}</div>
                </td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-semibold">{{ $line['batch'] }}</div>
                    <div class="font-mono text-xs text-rose-700">Exp: {{ $line['exp'] }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($line['to_pick']) }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums text-teal-700">{{ number_format($line['picked']) }}</td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$line['picked'] >= $line['to_pick'] ? 'COMPLETED' : 'PENDING'" />
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
