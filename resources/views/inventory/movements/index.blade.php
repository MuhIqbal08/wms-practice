@php
    $movements = [
        ['number' => 'MOV-202612-000045', 'time' => '2026-12-05 14:22', 'type' => \App\Enums\MovementType::PUTAWAY_IN, 'sku' => 'MED-PARA-500', 'bin' => 'Z3-PIC-R01-B01', 'before' => 50, 'change' => 100, 'after' => 150, 'ref' => 'GRN-202612-0001', 'actor' => 'Agus Pratama'],
        ['number' => 'MOV-202612-000044', 'time' => '2026-12-05 14:22', 'type' => \App\Enums\MovementType::PUTAWAY_OUT, 'sku' => 'MED-PARA-500', 'bin' => 'Z1-REC-R01-B01', 'before' => 100, 'change' => -100, 'after' => 0, 'ref' => 'GRN-202612-0001', 'actor' => 'Agus Pratama'],
        ['number' => 'MOV-202612-000043', 'time' => '2026-12-05 13:10', 'type' => \App\Enums\MovementType::OUTBOUND_SHIP, 'sku' => 'DEV-MASK-N95', 'bin' => 'Z3-PIC-R01-B02', 'before' => 200, 'change' => -120, 'after' => 80, 'ref' => 'SO-202612-0011', 'actor' => 'Dewi Lestari'],
        ['number' => 'MOV-202612-000042', 'time' => '2026-12-05 11:05', 'type' => \App\Enums\MovementType::ADJUSTMENT_MINUS, 'sku' => 'PKG-BOX-M', 'bin' => 'Z2-BUL-R02-B02', 'before' => 460, 'change' => -10, 'after' => 450, 'ref' => 'ADJ-202612-0002', 'actor' => 'Budi Santoso'],
        ['number' => 'MOV-202612-000041', 'time' => '2026-12-05 09:30', 'type' => \App\Enums\MovementType::QC_RELEASE, 'sku' => 'MED-PARA-500', 'bin' => 'Z4-QUA-R01-B01', 'before' => 0, 'change' => 100, 'after' => 100, 'ref' => 'QC-202612-0001', 'actor' => 'Rudi Hartono'],
    ];
@endphp

<x-layouts.app title="Immutable Stock Movement Ledger" activeMenu="ledger">
    <x-slot:subtitle>Append-only audit trail of every inventory balance change (before, delta, after).</x-slot:subtitle>

    <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl px-4 py-3 text-xs font-semibold">
        Ledger Integrity Lock: Records in <span class="font-mono font-bold">stock_movements</span> are strictly immutable and cannot be edited or deleted.
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Movement #</th>
                <th class="py-3.5 px-5">Timestamp</th>
                <th class="py-3.5 px-5">Type</th>
                <th class="py-3.5 px-5">SKU / Bin</th>
                <th class="py-3.5 px-5 text-right">Before</th>
                <th class="py-3.5 px-5 text-right">Change</th>
                <th class="py-3.5 px-5 text-right">After</th>
                <th class="py-3.5 px-5">Reference / Actor</th>
            </tr>
        </x-slot:head>

        @foreach ($movements as $mov)
            <tr>
                <td class="py-3.5 px-5 font-mono text-xs font-bold text-brand-navy">{{ $mov['number'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs text-slate-600">{{ $mov['time'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$mov['type']" /></td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-bold text-slate-800">{{ $mov['sku'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $mov['bin'] }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums text-slate-600">{{ number_format($mov['before']) }}</td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-bold {{ $mov['change'] >= 0 ? 'text-teal-700' : 'text-rose-700' }}">
                    {{ $mov['change'] >= 0 ? '+'.$mov['change'] : $mov['change'] }}
                </td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-bold text-brand-navy">{{ number_format($mov['after']) }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-semibold text-brand-navy">{{ $mov['ref'] }}</div>
                    <div class="text-xs text-slate-600">{{ $mov['actor'] }}</div>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
