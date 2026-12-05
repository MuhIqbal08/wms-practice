@php
    $receipts = [
        ['grn' => 'GRN-202612-0001', 'po' => 'PO-202612-0002', 'supplier' => 'PT Kalbe Enseval Putra', 'received_at' => '2026-12-05 09:30', 'dock' => 'Z1-REC-R01-B01', 'status' => \App\Enums\InboundStatus::QC_PENDING],
        ['grn' => 'GRN-202612-0002', 'po' => 'PO-202612-0001', 'supplier' => 'PT Kimia Farma Trading', 'received_at' => '2026-12-05 11:15', 'dock' => 'Z1-REC-R01-B02', 'status' => \App\Enums\InboundStatus::PUTAWAY_PENDING],
        ['grn' => 'GRN-202611-0045', 'po' => 'PO-202611-0098', 'supplier' => 'PT Kimia Farma Trading', 'received_at' => '2026-11-30 14:20', 'dock' => 'Z1-REC-R01-B01', 'status' => \App\Enums\InboundStatus::COMPLETED],
    ];
@endphp

<x-layouts.app title="Goods Receipts (Receiving Dock)" activeMenu="inbound-orders">
    <x-slot:subtitle>Physical receiving records at the warehouse receiving dock.</x-slot:subtitle>

    <x-slot:actions>
        <x-button :href="route('inbound.receipts.create')">+ Record Physical Receipt</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">GRN Number</th>
                <th class="py-3.5 px-5">PO Reference</th>
                <th class="py-3.5 px-5">Supplier</th>
                <th class="py-3.5 px-5">Staging Bin</th>
                <th class="py-3.5 px-5">Received At</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($receipts as $grn)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $grn['grn'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $grn['po'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $grn['supplier'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs font-bold text-brand-navy">{{ $grn['dock'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $grn['received_at'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$grn['status']" /></td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
