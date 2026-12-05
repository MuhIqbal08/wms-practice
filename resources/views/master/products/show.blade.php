<x-layouts.app title="Product Detail" activeMenu="products">
    <x-slot:subtitle>
        <span class="font-mono font-bold text-brand-navy">{{ $product->sku }}</span> - {{ $product->name }}
    </x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.products.index')">Back to Catalog</x-button>
    </x-slot:actions>

    <div x-data="{ tab: 'overview' }" class="space-y-5">
        <div class="flex flex-wrap gap-2 border-b border-border-subtle pb-3">
            <button
                type="button"
                @click="tab = 'overview'"
                :class="tab === 'overview' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Overview
            </button>
            <button
                type="button"
                @click="tab = 'uoms'"
                :class="tab === 'uoms' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                UoM Conversions ({{ $product->uoms->count() }})
            </button>
            <button
                type="button"
                @click="tab = 'batches'"
                :class="tab === 'batches' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Stock Balances ({{ $product->inventoryBalances->count() }})
            </button>
        </div>

        <div x-show="tab === 'overview'" class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">SKU</div>
                <div class="font-mono font-bold text-brand-navy mt-1">{{ $product->sku }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Barcode</div>
                <div class="font-mono font-bold text-slate-800 mt-1">{{ $product->barcode ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Base UoM</div>
                <div class="font-bold text-slate-800 mt-1">{{ $product->base_uom }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Rotation Policy</div>
                <div class="mt-1"><x-status-badge :status="$product->rotation_method" /></div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Category</div>
                <div class="font-semibold text-slate-800 mt-1">{{ $product->category ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Min. Stock Alert</div>
                <div class="font-mono font-bold text-slate-800 mt-1">{{ number_format((float) $product->min_stock_alert, 0) }} {{ $product->base_uom }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Unit Cost</div>
                <div class="font-mono font-bold text-slate-800 mt-1">Rp {{ number_format((float) $product->unit_cost, 0, ',', '.') }}</div>
            </div>
        </div>

        <div x-show="tab === 'uoms'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">Packaging UoM</th>
                        <th class="py-3.5 px-5 text-right">Conversion Factor (Base: {{ $product->base_uom }})</th>
                        <th class="py-3.5 px-5">Package Barcode</th>
                    </tr>
                </x-slot:head>
                @forelse ($product->uoms as $uom)
                    <tr>
                        <td class="py-3.5 px-5 font-bold text-brand-navy">{{ $uom->uom_name }}</td>
                        <td class="py-3.5 px-5 text-right font-mono tabular-nums">{{ number_format((float) $uom->conversion_factor, 4) }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $uom->barcode ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3"><x-empty-state title="No UoM conversions" description="Only base UoM is configured for this product." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

        <div x-show="tab === 'batches'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">Batch Number</th>
                        <th class="py-3.5 px-5">Expiry Date</th>
                        <th class="py-3.5 px-5">Bin Location</th>
                        <th class="py-3.5 px-5 text-right">On-Hand</th>
                        <th class="py-3.5 px-5 text-right">Allocated</th>
                        <th class="py-3.5 px-5 text-right">Available</th>
                    </tr>
                </x-slot:head>
                @forelse ($product->inventoryBalances as $balance)
                    <tr>
                        <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $balance->batch?->batch_number ?? 'NON-BATCH' }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $balance->batch?->expiry_date?->toDateString() ?? '-' }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $balance->bin->code }}</td>
                        <td class="py-3.5 px-5 text-right tabular-nums">{{ number_format((float) $balance->qty_on_hand, 0) }}</td>
                        <td class="py-3.5 px-5 text-right tabular-nums text-amber-800">{{ number_format((float) $balance->qty_allocated, 0) }}</td>
                        <td class="py-3.5 px-5 text-right font-bold tabular-nums text-teal-700">{{ number_format($balance->available_qty, 0) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-empty-state title="No stock balances" description="This product has no stock in any bin yet." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>
    </div>
</x-layouts.app>
