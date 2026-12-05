<x-layouts.scanner title="BLIND COUNT: OPN-202612-0001" warehouseCode="WH-JKT-01" :backUrl="route('inventory.opname.index')">
    <div x-data="{ binScan: 'Z3-PIC-R01-B02', countedQty: '' }" class="space-y-4">
        {{-- Blind Count Rule Notice --}}
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-3.5 text-xs font-semibold">
            Blind Count Mode: System expected quantities are hidden. Count physical units in the bin accurately.
        </div>

        {{-- Target Bin Card --}}
        <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                <span>Frozen Bin Location</span>
                <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">LOCKED</span>
            </div>
            <div class="text-2xl font-extrabold font-mono text-brand-navy">Z3-PIC-R01-B02</div>
            <div class="pt-2 border-t border-border-subtle text-sm">
                <div class="font-bold text-slate-800">Amoxicillin 500mg Capsule</div>
                <div class="font-mono text-xs text-slate-600">SKU: MED-AMOX-500 | Batch: LOT-MED-AMOX-500-A</div>
            </div>
        </div>

        {{-- Scan Bin Verification --}}
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
            <label for="opname-bin" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                Verify Bin Barcode
            </label>
            <input
                id="opname-bin"
                type="text"
                x-model="binScan"
                class="w-full h-12 px-4 rounded-xl border border-[#DCE0EC] font-mono font-bold text-base uppercase focus:border-brand-navy focus:outline-none"
            >
        </div>

        {{-- Physical Count Input --}}
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
            <label for="opname-qty" class="block text-xs font-bold uppercase tracking-wider text-brand-navy">
                Physical Counted Quantity (PCS)
            </label>
            <input
                id="opname-qty"
                type="number"
                x-model="countedQty"
                x-init="$el.focus()"
                placeholder="Enter physical count..."
                class="w-full h-14 px-4 rounded-xl border-2 border-[#DCE0EC] text-2xl font-mono font-extrabold tabular-nums focus:border-brand-navy focus:outline-none"
            >
        </div>
    </div>

    <x-slot:footer>
        <a
            href="{{ route('inventory.opname.index') }}"
            class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
        >
            Submit Blind Count
        </a>
    </x-slot:footer>
</x-layouts.scanner>
