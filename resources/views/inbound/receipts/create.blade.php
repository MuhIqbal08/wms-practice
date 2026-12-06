<x-layouts.app title="Receiving Dock: Record Goods Receipt" activeMenu="inbound-orders">
    <x-slot:subtitle>Record physical quantities, batch numbers, expiry dates, and staging bin at dock.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.orders.index')">Back to Receipts</x-button>
    </x-slot:actions>

    <form action="{{ route('inbound.receipts.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Receipt Header
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-select
                    name="purchase_order_id"
                    label="Reference PO / ASN (Optional)"
                    :options="$purchaseOrders->mapWithKeys(fn ($po) => [$po->id => $po->po_number.' - '.$po->supplier->name])->all()"
                />
                <x-form-select
                    name="supplier_id"
                    label="Supplier"
                    :options="$suppliers->mapWithKeys(fn ($s) => [$s->id => $s->code.' - '.$s->name])->all()"
                    required
                />
                <x-form-select
                    name="staging_bin_id"
                    label="Receiving Staging Bin"
                    :options="$stagingBins->mapWithKeys(fn ($b) => [$b->id => $b->code])->all()"
                    required
                />
            </div>
            <x-form-input name="notes" label="Receiving Notes" placeholder="Seal intact, unloaded at Dock 1..." />
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Physical Count &amp; Batch Assignment
            </h2>

            <div class="p-4 rounded-xl bg-canvas-bg border border-border-subtle space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="lg:col-span-2">
                        <label for="rec-product" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Product SKU</label>
                        <select id="rec-product" name="items[0][product_id]" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm" required>
                            @foreach ($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->sku }} - {{ $prod->name }} {{ $prod->requires_qc ? '(QC Req)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-form-input name="items[0][received_qty]" type="number" step="0.0001" label="Received Qty" value="100" required />
                    <x-form-input name="items[0][batch_number]" label="Batch / Lot Number" placeholder="LOT-202612-01" />
                    <x-form-input name="items[0][expiry_date]" type="date" label="Expiry Date" value="{{ now()->addYear()->toDateString() }}" />
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inbound.orders.index')">Cancel</x-button>
            <x-button type="submit">Confirm Receipt &amp; Post to Ledger</x-button>
        </div>
    </form>
</x-layouts.app>
