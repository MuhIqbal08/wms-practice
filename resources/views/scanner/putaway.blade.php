<x-layouts.scanner title="SCAN PUT-AWAY" :warehouseCode="$currentWarehouseCode ?? 'WH-JKT-01'" :backUrl="route('scanner.index')">
    @if ($task === null)
        <div class="bg-white rounded-2xl p-6 border border-border-subtle text-center">
            <x-empty-state title="No pending put-away tasks" description="All received goods have been placed into storage bins." />
        </div>
    @else
        <form action="{{ route('inbound.putaway.store', $task) }}" method="POST" class="space-y-4">
            @csrf

            <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-2">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Recommended Storage Bin</div>
                <div class="text-2xl font-extrabold font-mono text-brand-navy">{{ $recommendedBin?->code ?? 'Select Bin' }}</div>
                <div class="text-sm font-bold text-slate-800">{{ $task->product->name }}</div>
                <div class="font-mono text-xs text-slate-600">SKU: {{ $task->product->sku }} | From: {{ $task->sourceBin->code }}</div>
            </div>

            <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-3">
                <x-form-select
                    name="destination_bin_id"
                    label="Destination Bin"
                    :options="$storageBins->mapWithKeys(fn ($b) => [$b->id => $b->code])->all()"
                    :selected="$recommendedBin?->id"
                    required
                />
                <x-form-input
                    name="qty"
                    type="number"
                    step="0.0001"
                    label="Confirmed Qty"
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
    @endif
</x-layouts.scanner>
