<x-layouts.app title="Create Stock Transfer" activeMenu="transfers">
    <x-slot:subtitle>Initiate a Bin-to-Bin replenishment or Inter-Warehouse stock transfer.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inventory.transfers.index')">Back to Transfers</x-button>
    </x-slot:actions>

    <form
        action="{{ route('inventory.transfers.store') }}"
        method="POST"
        x-data="{ transferType: 'BIN_TO_BIN' }"
        class="space-y-6"
    >
        @csrf

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Transfer Configuration
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="trf-type" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Transfer Type</label>
                    <select id="trf-type" name="type" x-model="transferType" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                        <option value="BIN_TO_BIN">Bin-to-Bin Transfer</option>
                        <option value="INTER_WAREHOUSE">Inter-Warehouse Transfer</option>
                    </select>
                </div>

                <div x-show="transferType === 'INTER_WAREHOUSE'" x-cloak>
                    <x-form-select
                        name="destination_warehouse_id"
                        label="Destination Warehouse"
                        :options="$warehouses->mapWithKeys(fn ($w) => [$w->id => $w->code.' - '.$w->name])->all()"
                    />
                </div>

                <x-form-input name="notes" label="Notes" placeholder="Replenish pick face bin..." />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 pt-2">
                <x-form-select
                    name="product_id"
                    label="Product SKU"
                    :options="$products->mapWithKeys(fn ($p) => [$p->id => $p->sku.' - '.$p->name])->all()"
                    required
                />
                <x-form-select
                    name="batch_id"
                    label="Batch (If Applicable)"
                    :options="$batches->mapWithKeys(fn ($b) => [$b->id => $b->batch_number])->all()"
                />
                <x-form-select
                    name="source_bin_id"
                    label="Source Bin"
                    :options="$bins->mapWithKeys(fn ($b) => [$b->id => $b->code])->all()"
                    required
                />
                <div x-show="transferType === 'BIN_TO_BIN'">
                    <x-form-select
                        name="destination_bin_id"
                        label="Destination Bin"
                        :options="$bins->mapWithKeys(fn ($b) => [$b->id => $b->code])->all()"
                    />
                </div>
                <x-form-input name="qty" type="number" step="0.0001" label="Transfer Qty (Base UoM)" value="10" required />
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('inventory.transfers.index')">Cancel</x-button>
            <x-button type="submit">Execute Transfer</x-button>
        </div>
    </form>
</x-layouts.app>
