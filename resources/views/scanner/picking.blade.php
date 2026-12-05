<x-layouts.scanner title="PICKING: PCK-202612-0001" warehouseCode="WH-JKT-01" :backUrl="route('scanner.index')">
    <div
        x-data="{
            binScan: '',
            skuScan: '',
            qtyPicked: 50,
            expectedBin: 'Z3-PIC-R01-B02',
            expectedBarcode: '8990001000002',
            get binOk() { return this.binScan.trim().toUpperCase() === this.expectedBin; },
            get skuOk() { return this.skuScan.trim() === this.expectedBarcode || this.skuScan.trim().toUpperCase() === 'MED-AMOX-500'; }
        }"
        class="space-y-4"
    >
        {{-- Route Progress --}}
        <div class="flex items-center justify-between text-xs font-bold text-slate-700 px-1">
            <span>Step 2 of 3 (Route Seq #140)</span>
            <span class="font-mono text-brand-navy">SO-202612-0010</span>
        </div>

        {{-- Instruction Card --}}
        <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                <span>Go To Bin</span>
                <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-200">FEFO Priority</span>
            </div>
            <div class="text-2xl font-extrabold font-mono text-brand-navy">Z3-PIC-R01-B02</div>
            <div class="pt-2 border-t border-border-subtle space-y-1">
                <div class="text-sm font-bold text-slate-800">Amoxicillin 500mg Capsule</div>
                <div class="font-mono text-xs text-slate-600">Batch: LOT-MED-AMOX-500-A (Exp: 2027-01-20)</div>
                <div class="text-base font-extrabold text-teal-700">Pick Quantity: 50 PCS</div>
            </div>
        </div>

        {{-- Scan Inputs --}}
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-3">
            <label for="sc-pick-bin" class="block text-xs font-bold uppercase tracking-wider text-brand-navy">
                1. Scan Bin Barcode
            </label>
            <input
                id="sc-pick-bin"
                type="text"
                x-model="binScan"
                x-init="$el.focus()"
                placeholder="Scan Z3-PIC-R01-B02..."
                class="w-full h-14 px-4 rounded-xl border-2 text-lg font-mono font-bold uppercase focus:outline-none"
                :class="binScan === '' ? 'border-[#DCE0EC] focus:border-brand-navy' : (binOk ? 'border-teal-600 bg-teal-50 text-teal-900' : 'border-rose-500 bg-rose-50 text-rose-900')"
            >

            <label for="sc-pick-sku" class="block text-xs font-bold uppercase tracking-wider text-brand-navy pt-2">
                2. Scan Product Barcode
            </label>
            <input
                id="sc-pick-sku"
                type="text"
                x-model="skuScan"
                placeholder="Scan 8990001000002..."
                class="w-full h-14 px-4 rounded-xl border-2 text-lg font-mono font-bold focus:outline-none"
                :class="skuScan === '' ? 'border-[#DCE0EC] focus:border-brand-navy' : (skuOk ? 'border-teal-600 bg-teal-50 text-teal-900' : 'border-rose-500 bg-rose-50 text-rose-900')"
            >
        </div>

        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
            <label for="sc-pick-qty" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Picked Qty (PCS)</label>
            <input id="sc-pick-qty" type="number" x-model="qtyPicked" class="w-full h-12 px-4 rounded-xl border border-[#DCE0EC] text-xl font-mono font-extrabold tabular-nums">
        </div>
    </div>

    <x-slot:footer>
        <a
            href="{{ route('outbound.picking.execute', ['id' => 1]) }}"
            class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
        >
            Confirm Pick Line (50 PCS)
        </a>
    </x-slot:footer>
</x-layouts.scanner>
