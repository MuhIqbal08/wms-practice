<x-layouts.app title="Stock Adjustments &amp; Approvals" activeMenu="adjustments">
    <x-slot:subtitle>Maker-Checker approval workflow for inventory variances and write-offs.</x-slot:subtitle>

    <x-slot:actions>
        @can('create', \App\Models\StockAdjustment::class)
            <x-button x-data @click="$dispatch('open-modal', 'request-adjustment')">+ Request Adjustment</x-button>
        @endcan
    </x-slot:actions>

    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl px-4 py-3 text-xs font-semibold">
        Segregation of Duties (SoD): The user who requested an adjustment (<span class="font-mono">requested_by</span>) is strictly prohibited from approving or rejecting it.
    </div>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Adjustment #</th>
                <th class="py-3.5 px-5">Reason</th>
                <th class="py-3.5 px-5">Items / Delta</th>
                <th class="py-3.5 px-5">Requested / Approved By</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Decision</th>
            </tr>
        </x-slot:head>

        @forelse ($adjustments as $adj)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $adj->adjustment_number }}</td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$adj->reason_code" />
                    <div class="text-xs text-slate-600 mt-1">{{ $adj->notes }}</div>
                </td>
                <td class="py-3.5 px-5 text-xs space-y-1">
                    @foreach ($adj->items as $item)
                        @php $delta = (float) $item->qty_adjustment; @endphp
                        <div>
                            <span class="font-mono font-bold">{{ $item->product->sku }}</span> ({{ $item->bin->code }}):
                            <span class="font-mono font-bold {{ $delta >= 0 ? 'text-teal-700' : 'text-rose-700' }}">
                                {{ $delta >= 0 ? '+'.number_format($delta, 0) : number_format($delta, 0) }}
                            </span>
                        </div>
                    @endforeach
                </td>
                <td class="py-3.5 px-5 text-xs">
                    <div class="font-semibold text-slate-800">Req: {{ $adj->requester->name }}</div>
                    <div class="text-slate-600">Dec: {{ $adj->approver?->name ?? '-' }}</div>
                </td>
                <td class="py-3.5 px-5"><x-status-badge :status="$adj->status" /></td>
                <td class="py-3.5 px-5 text-right">
                    @if ($adj->status === \App\Enums\AdjustmentStatus::PENDING_APPROVAL)
                        @can('approve', $adj)
                            <div class="inline-flex items-center gap-2">
                                <form action="{{ route('inventory.adjustments.approve', $adj) }}" method="POST" class="inline">
                                    @csrf
                                    <x-button type="submit">Approve</x-button>
                                </form>
                                <x-button variant="danger" x-data @click="$dispatch('open-modal', 'reject-adj-{{ $adj->id }}')">Reject</x-button>
                            </div>
                        @else
                            <span class="text-xs text-slate-500 font-medium">Awaiting Manager</span>
                        @endcan
                    @else
                        <span class="text-xs text-slate-500 font-medium">Finalized</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6"><x-empty-state title="No stock adjustments" description="Submit an adjustment request when inventory variances occur." /></td>
            </tr>
        @endforelse
    </x-data-table>

    @foreach ($adjustments->where('status', \App\Enums\AdjustmentStatus::PENDING_APPROVAL) as $adj)
        @can('reject', $adj)
            <x-modal :name="'reject-adj-' . $adj->id" :title="'Reject ' . $adj->adjustment_number">
                <form action="{{ route('inventory.adjustments.reject', $adj) }}" method="POST" class="space-y-4">
                    @csrf
                    <x-form-input name="rejection_reason" label="Rejection Reason" placeholder="Recount required before adjustment..." required />
                    <div class="flex justify-end gap-2 pt-2">
                        <x-button variant="secondary" @click="$dispatch('close-modal', 'reject-adj-{{ $adj->id }}')">Cancel</x-button>
                        <x-button type="submit" variant="danger">Confirm Rejection</x-button>
                    </div>
                </form>
            </x-modal>
        @endcan
    @endforeach

    @can('create', \App\Models\StockAdjustment::class)
        <x-modal name="request-adjustment" title="Request Stock Adjustment">
            <form action="{{ route('inventory.adjustments.store') }}" method="POST" class="space-y-4">
                @csrf
                <x-form-select
                    name="reason_code"
                    label="Reason Code"
                    :options="collect(\App\Enums\AdjustmentReason::cases())->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all()"
                    required
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-select
                        name="bin_id"
                        label="Bin Location"
                        :options="$bins->mapWithKeys(fn ($b) => [$b->id => $b->code])->all()"
                        required
                    />
                    <x-form-select
                        name="product_id"
                        label="Product SKU"
                        :options="$products->mapWithKeys(fn ($p) => [$p->id => $p->sku.' - '.$p->name])->all()"
                        required
                    />
                </div>
                <x-form-input name="qty_adjustment" type="number" step="0.0001" label="Adjustment Qty (+ or -)" placeholder="-5" required />
                <x-form-input name="notes" label="Justification Notes" placeholder="Physical damage found during cycle count..." required />
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="$dispatch('close-modal', 'request-adjustment')">Cancel</x-button>
                    <x-button type="submit">Submit Request</x-button>
                </div>
            </form>
        </x-modal>
    @endcan
</x-layouts.app>
