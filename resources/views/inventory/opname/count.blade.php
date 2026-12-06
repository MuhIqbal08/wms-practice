<x-layouts.scanner :title="'BLIND COUNT: ' . $opname->opname_number" :warehouseCode="$currentWarehouseCode ?? 'WH-JKT-01'" :backUrl="route('inventory.opnames.index')">
    <div class="space-y-4">
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-3.5 text-xs font-semibold">
            Blind Count Mode: System expected quantities are hidden. Count physical units in each bin accurately.
        </div>

        @forelse ($items as $item)
            <form action="{{ route('inventory.opnames.submit-count', $opname) }}" method="POST" class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-3">
                @csrf
                <input type="hidden" name="opname_item_id" value="{{ $item->id }}">

                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                    <span class="font-mono text-base font-extrabold text-brand-navy">{{ $item->bin->code }}</span>
                    @if ($item->counted_qty !== null)
                        <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-200">Counted: {{ number_format((float) $item->counted_qty, 0) }}</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">Pending</span>
                    @endif
                </div>

                <div class="text-sm">
                    <div class="font-bold text-slate-800">{{ $item->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">SKU: {{ $item->product->sku }} | Batch: {{ $item->batch?->batch_number ?? 'NON-BATCH' }}</div>
                </div>

                <div class="flex items-center gap-2">
                    <input
                        type="number"
                        step="0.0001"
                        name="counted_qty"
                        value="{{ $item->counted_qty !== null ? (float) $item->counted_qty : '' }}"
                        placeholder="Physical qty..."
                        class="flex-1 h-12 px-3.5 rounded-xl border-2 border-[#DCE0EC] text-lg font-mono font-extrabold tabular-nums focus:border-brand-navy focus:outline-none"
                        required
                    >
                    <button type="submit" class="h-12 px-4 rounded-xl bg-brand-navy hover:bg-brand-navy-hover text-white text-xs font-bold uppercase tracking-wider">
                        Save
                    </button>
                </div>
            </form>
        @empty
            <div class="bg-white rounded-xl p-6 text-center text-sm text-slate-600">
                No items in this opname session.
            </div>
        @endforelse
    </div>
</x-layouts.scanner>
