<x-layouts.app title="Create Purchase Order / ASN" activeMenu="inbound-po">
    <x-slot:subtitle>Register an expected inbound shipment from a supplier.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.po.index')">Back to PO List</x-button>
    </x-slot:actions>

    <form
        action="{{ route('inbound.po.index') }}"
        method="GET"
        x-data="{ items: [{ sku: 'MED-PARA-500', qty: 500, cost: 1200 }] }"
        class="space-y-6"
    >
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                ASN / Purchase Order Header
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-form-input name="po_number" label="PO / ASN Number" value="PO-202612-0004" required />
                <x-form-select
                    name="supplier_id"
                    label="Supplier"
                    :options="['1' => 'SUP-001 - PT Kimia Farma Trading', '2' => 'SUP-002 - PT Kalbe Enseval Putra', '3' => 'SUP-003 - PT Indo Packaging Utama']"
                    required
                />
                <x-form-select
                    name="warehouse_id"
                    label="Destination Warehouse"
                    :options="['1' => 'WH-JKT-01 - Jakarta Central Hub', '2' => 'WH-SBY-01 - Surabaya East Hub']"
                    selected="1"
                    required
                />
                <x-form-input name="expected_date" type="date" label="Expected Arrival Date" value="2026-12-08" required />
            </div>
            <x-form-input name="notes" label="Delivery Notes" placeholder="Dock 1 morning delivery slot..." />
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Ordered Line Items</h2>
                <x-button variant="secondary" @click="items.push({ sku: '', qty: 100, cost: 0 })">+ Add Item</x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Product SKU</label>
                            <select x-model="item.sku" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm">
                                <option value="MED-PARA-500">MED-PARA-500 - Paracetamol 500mg Tablet</option>
                                <option value="MED-AMOX-500">MED-AMOX-500 - Amoxicillin 500mg Capsule</option>
                                <option value="DEV-MASK-N95">DEV-MASK-N95 - Medical Respirator Mask N95</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Ordered Qty (Base UoM)</label>
                            <input type="number" x-model="item.qty" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums">
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Unit Cost (IDR)</label>
                                <input type="number" x-model="item.cost" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums">
                            </div>
                            <x-button variant="danger" @click="items.splice(index, 1)" x-show="items.length > 1">Del</x-button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inbound.po.index')">Cancel</x-button>
            <x-button type="submit">Save &amp; Schedule ASN</x-button>
        </div>
    </form>
</x-layouts.app>
