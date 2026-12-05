<x-layouts.app title="Create Sales Order" activeMenu="outbound-orders">
    <x-slot:subtitle>Create a new outbound delivery request for stock allocation.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.orders.index')">Back to Sales Orders</x-button>
    </x-slot:actions>

    <form
        action="{{ route('outbound.orders.index') }}"
        method="GET"
        x-data="{ items: [{ sku: 'MED-PARA-500', qty: 100 }] }"
        class="space-y-6"
    >
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Sales Order Header
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-form-input name="so_number" label="SO Number" value="SO-202612-0013" required />
                <x-form-select
                    name="customer_id"
                    label="Customer"
                    :options="['1' => 'CUS-001 - RSUP Cipto Mangunkusumo', '2' => 'CUS-002 - Apotek Sehat Sentosa', '3' => 'CUS-003 - RSUD Dr. Soetomo']"
                    selected="1"
                    required
                />
                <x-form-select
                    name="warehouse_id"
                    label="Fulfillment Warehouse"
                    :options="['1' => 'WH-JKT-01 - Jakarta Central Hub', '2' => 'WH-SBY-01 - Surabaya East Hub']"
                    selected="1"
                    required
                />
                <x-form-input name="requested_ship_date" type="date" label="Requested Ship Date" value="2026-12-07" required />
            </div>

            <x-form-input name="shipping_address" label="Shipping Address" value="Jl. Diponegoro No. 71, Jakarta Pusat" required />
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Requested Items</h2>
                <x-button variant="secondary" @click="items.push({ sku: 'MED-AMOX-500', qty: 50 })">+ Add Line</x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Product SKU</label>
                            <select x-model="item.sku" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm">
                                <option value="MED-PARA-500">MED-PARA-500 - Paracetamol 500mg Tablet (Avail: 320 PCS)</option>
                                <option value="MED-AMOX-500">MED-AMOX-500 - Amoxicillin 500mg Capsule (Avail: 150 PCS)</option>
                                <option value="DEV-MASK-N95">DEV-MASK-N95 - Medical Respirator Mask N95 (Avail: 320 PCS)</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Requested Qty (PCS)</label>
                                <input type="number" x-model="item.qty" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums">
                            </div>
                            <x-button variant="danger" @click="items.splice(index, 1)" x-show="items.length > 1">Del</x-button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('outbound.orders.index')">Cancel</x-button>
            <x-button type="submit">Save Sales Order</x-button>
        </div>
    </form>
</x-layouts.app>
