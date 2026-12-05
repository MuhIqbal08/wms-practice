<x-layouts.app title="Products &amp; UoM Catalog" activeMenu="products">
    <x-slot:subtitle>Manage SKU master data, rotation policy (FEFO/FIFO), and unit conversions.</x-slot:subtitle>

    <x-slot:actions>
        @can('product.create')
            <x-button :href="route('master.products.create')">
                + Create Product
            </x-button>
        @endcan
    </x-slot:actions>

    <div x-data="{ query: '', rotation: 'ALL' }" class="space-y-4">
        <x-filter-bar title="SKU MASTER CATALOG" :defaultOpen="true">
            <x-slot:filters>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="prod-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Search SKU / Name</label>
                        <input id="prod-search" type="search" x-model="query" placeholder="Search SKU or name..." class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none">
                    </div>
                    <div>
                        <label for="prod-rotation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Rotation Policy</label>
                        <select id="prod-rotation" x-model="rotation" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All Policies</option>
                            <option value="FEFO">FEFO</option>
                            <option value="FIFO">FIFO</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <x-button variant="secondary" @click="query = ''; rotation = 'ALL'">Reset</x-button>
                    </div>
                </div>
            </x-slot:filters>
        </x-filter-bar>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">SKU / Product</th>
                    <th class="py-3.5 px-5">Category</th>
                    <th class="py-3.5 px-5">Base UoM</th>
                    <th class="py-3.5 px-5">Rotation</th>
                    <th class="py-3.5 px-5">Tracking Rules</th>
                    <th class="py-3.5 px-5 text-right">Unit Cost</th>
                    <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
            </x-slot:head>

            @forelse ($products as $prod)
                <tr x-show="(rotation === 'ALL' || rotation === '{{ $prod->rotation_method->value }}') && (query === '' || '{{ strtolower($prod->sku.' '.$prod->name) }}'.includes(query.toLowerCase()))">
                    <td class="py-3.5 px-5">
                        <a href="{{ route('master.products.show', $prod) }}" class="font-bold text-brand-navy hover:underline">
                            {{ $prod->name }}
                        </a>
                        <div class="font-mono text-xs text-slate-600">{{ $prod->sku }}</div>
                    </td>
                    <td class="py-3.5 px-5">{{ $prod->category ?? '-' }}</td>
                    <td class="py-3.5 px-5 font-mono font-bold">{{ $prod->base_uom }}</td>
                    <td class="py-3.5 px-5">
                        <x-status-badge :status="$prod->rotation_method" />
                    </td>
                    <td class="py-3.5 px-5 space-x-1">
                        @if ($prod->requires_batch)
                            <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[11px] font-bold">Batch/Exp</span>
                        @endif
                        @if ($prod->requires_qc)
                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-[11px] font-bold">QC Req</span>
                        @endif
                        @if (! $prod->requires_batch && ! $prod->requires_qc)
                            <span class="text-xs text-slate-500">Standard</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right font-mono tabular-nums">Rp {{ number_format((float) $prod->unit_cost, 0, ',', '.') }}</td>
                    <td class="py-3.5 px-5 text-right">
                        <x-button variant="secondary" :href="route('master.products.show', $prod)">
                            Detail
                        </x-button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state title="No products registered" description="Add your first SKU to start tracking inventory." />
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </div>
</x-layouts.app>
