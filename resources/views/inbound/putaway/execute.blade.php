<x-layouts.scanner :title="'PUT-AWAY: ' . $task->task_number" :warehouseCode="$currentWarehouseCode ?? 'WH-JKT-01'" :backUrl="route('inbound.putaway.index')">
    <form action="{{ route('inbound.putaway.store', $task) }}" method="POST" class="space-y-4">
        @csrf

        {{-- Instruction Card --}}
        <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-3">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                <span>Recommended Destination Bin</span>
                <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-200">Available</span>
            </div>
            <div class="text-2xl font-extrabold font-mono text-brand-navy tracking-tight">
                {{ $recommendedBin?->code ?? 'Select Bin' }}
            </div>
            <div class="pt-2 border-t border-border-subtle text-sm space-y-1">
                <div class="font-bold text-slate-800">{{ $task->product->name }}</div>
                <div class="font-mono text-xs text-slate-600">SKU: {{ $task->product->sku }} | Batch: {{ $task->batch?->batch_number ?? 'NON-BATCH' }}</div>
                <div class="text-xs font-semibold text-slate-700">From Dock: <span class="font-mono">{{ $task->sourceBin->code }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-3">
            <x-form-select
                name="destination_bin_id"
                label="Destination Storage Bin"
                :options="$storageBins->mapWithKeys(fn ($b) => [$b->id => $b->code . ' (Seq: ' . $b->pick_sequence . ')'])->all()"
                :selected="$recommendedBin?->id"
                required
            />

            <x-form-input
                name="qty"
                type="number"
                step="0.0001"
                label="Put-away Quantity"
                :value="(float) $task->qty_to_putaway - (float) $task->qty_putaway"
                required
            />
        </div>

        <button
            type="submit"
            class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
        >
            Confirm Put-away
        </button>
    </form>
</x-layouts.scanner>
