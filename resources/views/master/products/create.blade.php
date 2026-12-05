<x-layouts.app title="Create Product" activeMenu="products">
    <x-slot:subtitle>Register a new SKU with tracking policies and multi-UoM conversion rules.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.products.index')">
            Back to Catalog
        </x-button>
    </x-slot:actions>

    <form
        action="{{ route('master.products.index') }}"
        method="GET"
        x-data="{
            uoms: [{ uom_name: 'BOX', conversion_factor: '12', barcode: '' }]
        }"
        class="space-y-6"
    >
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Basic Product Information
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <x-form-input name="sku" label="SKU Code" placeholder="MED-PARA-500" required />
                <x-form-input name="barcode" label="Base Barcode (EAN-13)" placeholder="8990001000001" />
                <x-form-select
                    name="category"
                    label="Category"
                    :options="['Pharmaceuticals' => 'Pharmaceuticals', 'Medical Devices' => 'Medical Devices', 'Packaging Materials' => 'Packaging Materials']"
                    required
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <x-form-input name="name" label="Product Name" placeholder="Paracetamol 500mg Tablet" required />
                </div>
                <x-form-select
                    name="base_uom"
                    label="Base UoM"
                    :options="['PCS' => 'PCS - Pieces', 'BTL' => 'BTL - Bottle']"
                    selected="PCS"
                    required
                />
                <x-form-select
                    name="rotation_method"
                    label="Rotation Method"
                    :options="['FEFO' => 'FEFO (First-Expired, First-Out)', 'FIFO' => 'FIFO (First-In, First-Out)']"
                    selected="FEFO"
                    required
                />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-form-input name="min_stock_alert" type="number" label="Min. Stock Alert (Base UoM)" value="200" />
                <x-form-input name="unit_cost" type="number" label="Standard Unit Cost (IDR)" value="1200" />
                <x-form-input name="shelf_life_days" type="number" label="Shelf Life (Days)" value="730" />
            </div>

            <div class="flex flex-wrap gap-6 pt-2 text-sm text-slate-700">
                <label class="inline-flex items-center gap-2 font-medium">
                    <input type="checkbox" name="requires_batch" checked class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-navy">
                    <span>Requires Batch / Lot</span>
                </label>
                <label class="inline-flex items-center gap-2 font-medium">
                    <input type="checkbox" name="requires_expiry" checked class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-navy">
                    <span>Requires Expiry Date</span>
                </label>
                <label class="inline-flex items-center gap-2 font-medium">
                    <input type="checkbox" name="requires_qc" checked class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-navy">
                    <span>Requires Inbound QC</span>
                </label>
            </div>
        </div>

        {{-- Dynamic Multi-UoM Conversion Section --}}
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Packaging &amp; UoM Conversions</h2>
                    <p class="text-xs text-slate-600 mt-0.5">Define how cartons, boxes, or pallets convert into the base UoM.</p>
                </div>
                <x-button
                    variant="secondary"
                    @click="uoms.push({ uom_name: '', conversion_factor: '', barcode: '' })"
                >
                    + Add UoM Row
                </x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(uom, index) in uoms" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">UoM Name</label>
                            <input type="text" x-model="uom.uom_name" placeholder="BOX / CTN" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Conversion Factor</label>
                            <input type="number" x-model="uom.conversion_factor" placeholder="12" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Package Barcode</label>
                            <input type="text" x-model="uom.barcode" placeholder="8990002000001" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm font-mono">
                        </div>
                        <div class="flex justify-end">
                            <x-button variant="danger" @click="uoms.splice(index, 1)" x-show="uoms.length > 1">
                                Remove
                            </x-button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <x-button variant="secondary" :href="route('master.products.index')">Cancel</x-button>
            <x-button type="submit">Save Product</x-button>
        </div>
    </form>
</x-layouts.app>
