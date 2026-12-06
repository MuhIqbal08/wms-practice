<x-layouts.app title="Goods Receipts (Receiving Dock)" activeMenu="inbound-orders">
    <x-slot:subtitle>Physical receiving records at the warehouse receiving dock.</x-slot:subtitle>

    <x-slot:actions>
        @can('create', \App\Models\GoodsReceipt::class)
            <x-button :href="route('inbound.receipts.create')">+ Record Physical Receipt</x-button>
        @endcan
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">GRN Number</th>
                <th class="py-3.5 px-5">PO Reference</th>
                <th class="py-3.5 px-5">Supplier</th>
                <th class="py-3.5 px-5 text-center">Items</th>
                <th class="py-3.5 px-5">Received At</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @forelse ($receipts as $grn)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $grn->grn_number }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $grn->purchaseOrder?->po_number ?? 'Direct Receipt' }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $grn->supplier->name }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $grn->items_count }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $grn->received_at?->format('Y-m-d H:i') ?? '-' }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$grn->status" /></td>
            </tr>
        @empty
            <tr>
                <td colspan="6"><x-empty-state title="No goods receipts" description="Record a physical receipt when supplier shipments arrive at the dock." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
