<x-layouts.app title="QC Inspection Queue" activeMenu="inbound-qc">
    <x-slot:subtitle>Inspect quarantined inbound stock before releasing to storage bins.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">QC Number</th>
                <th class="py-3.5 px-5">GRN Ref</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Batch Number</th>
                <th class="py-3.5 px-5 text-right">Inspected Qty</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @forelse ($inspections as $qc)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $qc->qc_number }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $qc->goodsReceiptItem?->goodsReceipt?->grn_number ?? '-' }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $qc->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $qc->product->sku }}</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $qc->batch?->batch_number ?? 'NON-BATCH' }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format((float) $qc->inspected_qty, 0) }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$qc->status" /></td>
                <td class="py-3.5 px-5 text-right">
                    @can('execute', $qc)
                        @if ($qc->status === \App\Enums\QcStatus::QUARANTINE)
                            <x-button :href="route('inbound.qc.inspect', $qc)">Inspect</x-button>
                        @else
                            <span class="text-xs text-slate-500 font-medium">Completed</span>
                        @endif
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7"><x-empty-state title="No QC inspections" description="Received items requiring QC will appear here automatically." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
