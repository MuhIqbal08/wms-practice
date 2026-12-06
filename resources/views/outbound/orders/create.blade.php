<x-layouts.app title="Create Sales Order" activeMenu="outbound-orders">
    <x-slot:subtitle>Create a new outbound delivery request with automatic FEFO/FIFO stock allocation.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.orders.index')">Back to Sales Orders</x-button>
    </x-slot:actions>

    <form
        action="{{ route('outbound.orders.store') }}"
        method="POST"
        x-data="{ items: [{ product_id: '{{ $products->first()?->id }}', requested_qty: 10 }] }"
        class="space-y-6"
    >
        @csrf

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-5">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-3">
                Sales Order Header
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-select
                    name="customer_id"
                    label="Customer"
                    :options="$customers->mapWithKeys(fn ($c) => [$c->id => $c->code.' - '.$c->name])->all()"
                    required
                />
                <x-form-input name="requested_ship_date" type="date" label="Requested Ship Date" value="{{ now()->addDay()->toDateString() }}" required />
            </div>

            <x-form-input name="shipping_address" label="Shipping Address" placeholder="Jl. Diponegoro No. 71, Jakarta Pusat" required />
            <x-form-input name="notes" label="Order Notes" placeholder="Priority delivery..." />
        </div>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Requested Items</h2>
                <x-button variant="secondary" @click="items.push({ product_id: '{{ $products->first()?->id }}', requested_qty: 10 })">+ Add Line</x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Product SKU</label>
                            <select :name="`items[${index}][product_id]`" x-model="item.product_id" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm" required>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}">{{ $prod->sku }} - {{ $prod->name }} ({{ $prod->rotation_method->value }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Requested Qty</label>
                                <input type="number" step="0.0001" :name="`items[${index}][requested_qty]`" x-model="item.requested_qty" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums" required>
                            </div>
                            <x-button variant="danger" @click="items.splice(index, 1)" x-show="items.length > 1">Del</x-button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('outbound.orders.index')">Cancel</x-button>
            <x-button type="submit">Create &amp; Allocate Stock</x-button>
        </div>
    </form>
</x-layouts.app>
