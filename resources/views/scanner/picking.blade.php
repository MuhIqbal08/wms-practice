<x-layouts.scanner title="GUIDED PICKING" :warehouseCode="$currentWarehouseCode ?? 'WH-JKT-01'" :backUrl="route('scanner.index')">
    @if ($pickItem === null)
        <div class="bg-white rounded-2xl p-6 border border-border-subtle text-center">
            <x-empty-state title="No pending pick lines" description="All allocated sales orders have been picked." />
        </div>
    @else
        @php $remaining = max(0, (float) $pickItem->qty_to_pick - (float) $pickItem->qty_picked); @endphp
        <form action="{{ route('outbound.picking.confirm', $pickItem->pickList) }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="pick_list_item_id" value="{{ $pickItem->id }}">

            <div class="flex items-center justify-between text-xs font-bold text-slate-700 px-1">
                <span>Route Seq #{{ $pickItem->bin->pick_sequence }}</span>
                <span class="font-mono text-brand-navy">{{ $pickItem->pickList->salesOrder->so_number }}</span>
            </div>

            <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-2">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                    <span>Go To Bin</span>
                    <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-200">{{ $pickItem->product->rotation_method->value }}</span>
                </div>
                <div class="text-2xl font-extrabold font-mono text-brand-navy">{{ $pickItem->bin->code }}</div>
                <div class="pt-2 border-t border-border-subtle space-y-1">
                    <div class="text-sm font-bold text-slate-800">{{ $pickItem->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">
                        Batch: {{ $pickItem->batch?->batch_number ?? 'NON-BATCH' }}
                        @if ($pickItem->batch?->expiry_date)
                            (Exp: {{ $pickItem->batch->expiry_date->toDateString() }})
                        @endif
                    </div>
                    <div class="text-base font-extrabold text-teal-700">Pick Quantity: {{ number_format($remaining, 0) }} {{ $pickItem->product->base_uom }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
                <label for="sc-pick-qty" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Picked Qty</label>
                <input id="sc-pick-qty" name="qty_picked" type="number" step="0.0001" value="{{ $remaining }}" class="w-full h-12 px-4 rounded-xl border border-[#DCE0EC] text-xl font-mono font-extrabold tabular-nums" required>
            </div>

            <button
                type="submit"
                class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
            >
                Confirm Pick Line
            </button>
        </form>
    @endif
</x-layouts.scanner>
