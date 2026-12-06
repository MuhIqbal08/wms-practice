<x-layouts.app title="Create Purchase Order / ASN" activeMenu="inbound-po">
    <x-slot:subtitle>Register an expected inbound shipment from a supplier.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('inbound.po.index')">Back to PO List</x-button>
    </x-slot:actions>

    <form
        action="{{ route('inbound.po.store') }}"
        method="POST"
        x-data="{ items: [{ product_id: '{{ $products->first()?->id }}', ordered_qty: 100, unit_cost: 0 }] }"
        class="space-y-6"
    >
        @csrf

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                ASN / Purchase Order Header
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select
                    name="supplier_id"
                    label="Supplier"
                    :options="$suppliers->mapWithKeys(fn ($s) => [$s->id => $s->code.' - '.$s->name])->all()"
                    required
                />
                <x-form-input name="expected_date" type="date" label="Expected Arrival Date" value="{{ now()->addDays(2)->toDateString() }}" />
            </div>
            <x-form-input name="notes" label="Delivery Notes" placeholder="Dock 1 morning delivery slot..." />
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Ordered Line Items</h2>
                <x-button variant="secondary" @click="items.push({ product_id: '{{ $products->first()?->id }}', ordered_qty: 100, unit_cost: 0 })">+ Add Item</x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Product SKU</label>
                            <select :name="`items[${index}][product_id]`" x-model="item.product_id" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm" required>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}">{{ $prod->sku }} - {{ $prod->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Ordered Qty (Base UoM)</label>
                            <input type="number" step="0.0001" :name="`items[${index}][ordered_qty]`" x-model="item.ordered_qty" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums" required>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Unit Cost (IDR)</label>
                                <input type="number" step="0.01" :name="`items[${index}][unit_cost]`" x-model="item.unit_cost" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums">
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
