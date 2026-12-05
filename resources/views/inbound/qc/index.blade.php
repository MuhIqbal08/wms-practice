@php
    $inspections = [
        ['id' => 1, 'qc_number' => 'QC-202612-0001', 'grn' => 'GRN-202612-0001', 'sku' => 'MED-PARA-500', 'product' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-202612-KF01', 'qty' => 1000, 'status' => 'QC_PENDING'],
        ['id' => 2, 'qc_number' => 'QC-202612-0002', 'grn' => 'GRN-202612-0001', 'sku' => 'MED-AMOX-500', 'product' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-202612-KF02', 'qty' => 500, 'status' => \App\Enums\QcStatus::PASSED],
        ['id' => 3, 'qc_number' => 'QC-202611-0041', 'grn' => 'GRN-202611-0045', 'sku' => 'DEV-MASK-N95', 'product' => 'Medical Respirator Mask N95', 'batch' => 'LOT-202611-MK09', 'qty' => 120, 'status' => \App\Enums\QcStatus::QUARANTINE],
    ];
@endphp

<x-layouts.app title="QC Inspection Queue" activeMenu="inbound-qc">
    <x-slot:subtitle>Inspect quarantined inbound stock before releasing to storage bins.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">QC Number</th>
                <th class="py-3.5 px-5">GRN Ref</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Batch Number</th>
                <th class="py-3.5 px-5 text-right">Quarantine Qty</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @foreach ($inspections as $qc)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $qc['qc_number'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $qc['grn'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $qc['product'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $qc['sku'] }}</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $qc['batch'] }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($qc['qty']) }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$qc['status']" /></td>
                <td class="py-3.5 px-5 text-right">
                    <x-button :href="route('inbound.qc.inspect', ['id' => $qc['id']])">Inspect</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
