@php
    $adjustments = [
        ['id' => 1, 'number' => 'ADJ-202612-0001', 'warehouse' => 'WH-JKT-01', 'reason' => \App\Enums\AdjustmentReason::OPNAME_VARIANCE, 'sku' => 'MED-AMOX-500', 'delta' => -5, 'requester' => 'Siti Rahma (IC)', 'approver' => '-', 'status' => \App\Enums\AdjustmentStatus::PENDING_APPROVAL],
        ['id' => 2, 'number' => 'ADJ-202612-0002', 'warehouse' => 'WH-JKT-01', 'reason' => \App\Enums\AdjustmentReason::DAMAGED, 'sku' => 'PKG-BOX-M', 'delta' => -10, 'requester' => 'Siti Rahma (IC)', 'approver' => 'Budi Santoso (Manager)', 'status' => \App\Enums\AdjustmentStatus::APPROVED],
        ['id' => 3, 'number' => 'ADJ-202611-0019', 'warehouse' => 'WH-SBY-01', 'reason' => \App\Enums\AdjustmentReason::LOST, 'sku' => 'DEV-MASK-N95', 'delta' => -20, 'requester' => 'Siti Rahma (IC)', 'approver' => 'Budi Santoso (Manager)', 'status' => \App\Enums\AdjustmentStatus::REJECTED],
    ];
@endphp

<x-layouts.app title="Stock Adjustments &amp; Approvals" activeMenu="adjustments">
    <x-slot:subtitle>Maker-Checker approval workflow for inventory variances and write-offs.</x-slot:subtitle>

    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-xs font-semibold">
        Segregation of Duties (SoD): The user who requested an adjustment (<span class="font-mono">requested_by</span>) is strictly prohibited from approving it.
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Adjustment #</th>
                <th class="py-3.5 px-5">Warehouse</th>
                <th class="py-3.5 px-5">Reason</th>
                <th class="py-3.5 px-5">SKU</th>
                <th class="py-3.5 px-5 text-right">Qty Delta</th>
                <th class="py-3.5 px-5">Requested By</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Decision</th>
            </tr>
        </x-slot:head>

        @foreach ($adjustments as $adj)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $adj['number'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $adj['warehouse'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$adj['reason']" /></td>
                <td class="py-3.5 px-5 font-mono text-xs font-bold">{{ $adj['sku'] }}</td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-bold {{ $adj['delta'] >= 0 ? 'text-teal-700' : 'text-rose-700' }}">
                    {{ $adj['delta'] >= 0 ? '+'.$adj['delta'] : $adj['delta'] }}
                </td>
                <td class="py-3.5 px-5 text-xs">
                    <div class="font-semibold text-slate-800">{{ $adj['requester'] }}</div>
                    <div class="text-slate-600">Approver: {{ $adj['approver'] }}</div>
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$adj['status']" /></td>
                <td class="py-3.5 px-5 text-right">
                    @if ($adj['status'] === \App\Enums\AdjustmentStatus::PENDING_APPROVAL)
                        <div class="inline-flex items-center gap-2">
                            <x-button x-data @click="$dispatch('open-modal', 'approve-adj')">Approve</x-button>
                            <x-button variant="danger" x-data @click="$dispatch('open-modal', 'reject-adj')">Reject</x-button>
                        </div>
                    @else
                        <span class="text-xs text-slate-500 font-medium">Finalized</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="approve-adj" title="Approve Stock Adjustment">
        <p class="text-sm text-slate-700">
            Approving <span class="font-mono font-bold text-brand-navy">ADJ-202612-0001</span> will immediately post a permanent stock movement of <span class="font-mono font-bold text-rose-700">-5 PCS</span> for <span class="font-mono font-bold">MED-AMOX-500</span>.
        </p>
        <x-slot:footer>
            <x-button variant="secondary" @click="$dispatch('close-modal', 'approve-adj')">Cancel</x-button>
            <x-button @click="$dispatch('close-modal', 'approve-adj')">Confirm Approval</x-button>
        </x-slot:footer>
    </x-modal>

    <x-modal name="reject-adj" title="Reject Stock Adjustment">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <x-form-input name="rejection_reason" label="Rejection Reason" placeholder="Recount required before adjustment..." required />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'reject-adj')">Cancel</x-button>
                <x-button variant="danger" @click="$dispatch('close-modal', 'reject-adj')">Confirm Rejection</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
