<x-layouts.app title="Receiving Dock: Record Goods Receipt" activeMenu="inbound-orders">
    <x-slot:subtitle>Record physical quantities, batch numbers, expiry dates, and staging bin at dock.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.receipts.index')">Back to Receipts</x-button>
    </x-slot:actions>

    <form action="{{ route('inbound.receipts.index') }}" method="GET" class="space-y-6">
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Receipt Header
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-select
                    name="purchase_order_id"
                    label="Reference PO / ASN"
                    :options="['1' => 'PO-202612-0001 - PT Kimia Farma Trading', '2' => 'PO-202612-0002 - PT Kalbe Enseval Putra']"
                    selected="1"
                    required
                />
                <x-form-select
                    name="staging_bin_id"
                    label="Receiving Staging Bin"
                    :options="['1' => 'Z1-REC-R01-B01 (Receiving Dock 1)', '2' => 'Z1-REC-R01-B02 (Receiving Dock 2)']"
                    selected="1"
                    required
                />
                <x-form-input name="grn_number" label="GRN Number" value="GRN-202612-0003" readonly />
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Physical Count &amp; Batch Assignment
            </h2>

            <div class="p-4 rounded-xl bg-canvas-bg border border-border-subtle space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="font-bold text-brand-navy">Paracetamol 500mg Tablet</span>
                        <span class="ml-2 font-mono text-xs text-slate-600">MED-PARA-500</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 font-bold border border-amber-200">QC Required -> Quarantine</span>
                        <span class="font-semibold text-slate-600">Expected: 1,000 PCS</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <x-form-input name="received_qty" type="number" label="Physical Received Qty (PCS)" value="1000" required />
                    <x-form-input name="batch_number" label="Batch / Lot Number" value="LOT-202612-KF01" required />
                    <x-form-input name="manufactured_date" type="date" label="Manufactured Date" value="2026-11-15" />
                    <x-form-input name="expiry_date" type="date" label="Expiry Date (FEFO)" value="2028-11-15" required />
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inbound.receipts.index')">Cancel</x-button>
            <x-button type="submit">Confirm Receipt &amp; Post to Ledger</x-button>
        </div>
    </form>
</x-layouts.app>
