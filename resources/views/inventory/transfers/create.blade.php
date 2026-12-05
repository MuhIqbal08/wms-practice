<x-layouts.app title="Create Stock Transfer" activeMenu="transfers">
    <x-slot:subtitle>Initiate a Bin-to-Bin replenishment or Inter-Warehouse stock transfer.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inventory.transfers.index')">Back to Transfers</x-button>
    </x-slot:actions>

    <form
        action="{{ route('inventory.transfers.index') }}"
        method="GET"
        x-data="{ transferType: 'BIN_TO_BIN' }"
        class="space-y-6"
    >
        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Transfer Configuration
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="trf-type" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Transfer Type</label>
                    <select id="trf-type" x-model="transferType" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                        <option value="BIN_TO_BIN">Bin-to-Bin Transfer</option>
                        <option value="INTER_WAREHOUSE">Inter-Warehouse Transfer</option>
                    </select>
                </div>

                <x-form-select
                    name="source_warehouse_id"
                    label="Source Warehouse"
                    :options="['1' => 'WH-JKT-01 - Jakarta Central Hub', '2' => 'WH-SBY-01 - Surabaya East Hub']"
                    selected="1"
                    required
                />

                <div x-show="transferType === 'INTER_WAREHOUSE'">
                    <x-form-select
                        name="destination_warehouse_id"
                        label="Destination Warehouse"
                        :options="['2' => 'WH-SBY-01 - Surabaya East Hub', '1' => 'WH-JKT-01 - Jakarta Central Hub']"
                        selected="2"
                    />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-2">
                <x-form-select
                    name="product_id"
                    label="Product SKU"
                    :options="['1' => 'MED-PARA-500 (LOT-A)', '2' => 'DEV-MASK-N95 (LOT-A)']"
                    selected="1"
                    required
                />
                <x-form-select
                    name="source_bin_id"
                    label="Source Bin"
                    :options="['1' => 'Z2-BUL-R01-B01 (Avail: 200)', '2' => 'Z2-BUL-R01-B02 (Avail: 150)']"
                    selected="1"
                    required
                />
                <x-form-select
                    name="destination_bin_id"
                    label="Destination Bin"
                    :options="['3' => 'Z3-PIC-R01-B01 (Pick Face)', '4' => 'Z3-PIC-R01-B03 (Pick Face)']"
                    selected="3"
                />
                <x-form-input name="qty" type="number" label="Transfer Qty (Base UoM)" value="50" required />
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inventory.transfers.index')">Cancel</x-button>
            <x-button type="submit">Execute Transfer</x-button>
        </div>
    </form>
</x-layouts.app>
