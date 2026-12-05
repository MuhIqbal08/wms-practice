<x-layouts.scanner title="PUT-AWAY: PUT-202612-0001" warehouseCode="WH-JKT-01" :backUrl="route('inbound.putaway.index')">
    <div
        x-data="{
            binCode: '',
            expectedBin: 'Z3-PIC-R01-B03',
            qty: 980,
            binMatched: false,
            checkBin() {
                this.binMatched = this.binCode.trim().toUpperCase() === this.expectedBin;
            }
        }"
        class="space-y-4"
    >
        {{-- Instruction Card --}}
        <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-3">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                <span>Recommended Destination Bin</span>
                <span class="px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-200">Empty / Available</span>
            </div>
            <div class="text-2xl font-extrabold font-mono text-brand-navy tracking-tight">
                Z3-PIC-R01-B03
            </div>
            <div class="pt-2 border-t border-border-subtle text-sm space-y-1">
                <div class="font-bold text-slate-800">Paracetamol 500mg Tablet</div>
                <div class="font-mono text-xs text-slate-600">SKU: MED-PARA-500 | Batch: LOT-202612-KF01</div>
                <div class="text-xs font-semibold text-slate-700">From Dock: <span class="font-mono">Z1-REC-R01-B01</span></div>
            </div>
        </div>

        {{-- Barcode Scan Input --}}
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-3">
            <label for="scan-bin" class="block text-xs font-bold uppercase tracking-wider text-brand-navy">
                Scan Destination Bin Barcode
            </label>
            <input
                id="scan-bin"
                type="text"
                x-model="binCode"
                @input="checkBin()"
                x-init="$el.focus()"
                placeholder="Scan Z3-PIC-R01-B03..."
                class="w-full h-14 px-4 rounded-xl border-2 text-lg font-mono font-bold uppercase focus:outline-none transition-colors"
                :class="binCode === '' ? 'border-[#DCE0EC] focus:border-brand-navy' : (binMatched ? 'border-teal-600 bg-teal-50 text-teal-900' : 'border-rose-500 bg-rose-50 text-rose-900')"
            >
            <p class="text-xs font-semibold" :class="binMatched ? 'text-teal-700' : 'text-slate-600'">
                <span x-show="binCode === ''">Tap field and scan rack bin label.</span>
                <span x-show="binCode !== '' && binMatched">Bin verified! Ready to confirm put-away.</span>
                <span x-show="binCode !== '' && !binMatched" class="text-rose-700">Bin mismatch. Expected Z3-PIC-R01-B03.</span>
            </p>
        </div>

        {{-- Quantity Input --}}
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
            <label for="putaway-qty" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                Put-away Quantity (PCS)
            </label>
            <input
                id="putaway-qty"
                type="number"
                x-model="qty"
                class="w-full h-12 px-4 rounded-xl border border-[#DCE0EC] text-lg font-mono font-bold tabular-nums focus:border-brand-navy focus:outline-none"
            >
        </div>
    </div>

    <x-slot:footer>
        <a
            href="{{ route('inbound.putaway.index') }}"
            class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
        >
            Confirm Put-away (980 PCS)
        </a>
    </x-slot:footer>
</x-layouts.scanner>
