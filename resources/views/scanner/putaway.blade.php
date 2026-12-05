<x-layouts.scanner title="SCAN PUT-AWAY" warehouseCode="WH-JKT-01" :backUrl="route('scanner.index')">
    <div
        x-data="{
            productScan: '',
            binScan: '',
            expectedSku: '8990001000001',
            expectedBin: 'Z3-PIC-R01-B03',
            qty: 980,
            get productOk() { return this.productScan.trim() === this.expectedSku || this.productScan.trim().toUpperCase() === 'MED-PARA-500'; },
            get binOk() { return this.binScan.trim().toUpperCase() === this.expectedBin; }
        }"
        class="space-y-4"
    >
        <div class="bg-white rounded-xl p-4 border-l-4 border-brand-navy shadow-xs space-y-2">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Target Storage Bin</div>
            <div class="text-2xl font-extrabold font-mono text-brand-navy">Z3-PIC-R01-B03</div>
            <div class="text-sm font-bold text-slate-800">Paracetamol 500mg Tablet</div>
            <div class="font-mono text-xs text-slate-600">SKU: MED-PARA-500 | Barcode: 8990001000001</div>
        </div>

        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-3">
            <label for="sc-put-sku" class="block text-xs font-bold uppercase tracking-wider text-brand-navy">
                1. Scan Product Barcode
            </label>
            <input
                id="sc-put-sku"
                type="text"
                x-model="productScan"
                x-init="$el.focus()"
                placeholder="Scan 8990001000001..."
                class="w-full h-14 px-4 rounded-xl border-2 text-lg font-mono font-bold focus:outline-none"
                :class="productScan === '' ? 'border-[#DCE0EC] focus:border-brand-navy' : (productOk ? 'border-teal-600 bg-teal-50 text-teal-900' : 'border-rose-500 bg-rose-50 text-rose-900')"
            >

            <label for="sc-put-bin" class="block text-xs font-bold uppercase tracking-wider text-brand-navy pt-2">
                2. Scan Destination Bin Barcode
            </label>
            <input
                id="sc-put-bin"
                type="text"
                x-model="binScan"
                placeholder="Scan Z3-PIC-R01-B03..."
                class="w-full h-14 px-4 rounded-xl border-2 text-lg font-mono font-bold uppercase focus:outline-none"
                :class="binScan === '' ? 'border-[#DCE0EC] focus:border-brand-navy' : (binOk ? 'border-teal-600 bg-teal-50 text-teal-900' : 'border-rose-500 bg-rose-50 text-rose-900')"
            >
        </div>

        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs space-y-2">
            <label for="sc-put-qty" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Confirmed Qty (PCS)</label>
            <input id="sc-put-qty" type="number" x-model="qty" class="w-full h-12 px-4 rounded-xl border border-[#DCE0EC] text-xl font-mono font-extrabold tabular-nums">
        </div>
    </div>

    <x-slot:footer>
        <a
            href="{{ route('scanner.index') }}"
            class="h-12 w-full bg-brand-navy hover:bg-brand-navy-hover text-white font-bold text-sm uppercase tracking-wider rounded-xl flex items-center justify-center transition-colors"
        >
            Confirm Put-away
        </a>
    </x-slot:footer>
</x-layouts.scanner>
