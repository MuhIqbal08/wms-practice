@php
    $products = [
        ['id' => 1, 'sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'category' => 'Pharmaceuticals', 'uom' => 'PCS', 'rotation' => \App\Enums\RotationMethod::FEFO, 'batch' => true, 'qc' => true, 'min_stock' => 200, 'cost' => 1200],
        ['id' => 2, 'sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'category' => 'Pharmaceuticals', 'uom' => 'PCS', 'rotation' => \App\Enums\RotationMethod::FEFO, 'batch' => true, 'qc' => true, 'min_stock' => 150, 'cost' => 2500],
        ['id' => 3, 'sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'category' => 'Medical Devices', 'uom' => 'PCS', 'rotation' => \App\Enums\RotationMethod::FEFO, 'batch' => true, 'qc' => true, 'min_stock' => 500, 'cost' => 12000],
        ['id' => 4, 'sku' => 'DEV-THERM-IR', 'name' => 'Infrared Forehead Thermometer', 'category' => 'Medical Devices', 'uom' => 'PCS', 'rotation' => \App\Enums\RotationMethod::FIFO, 'batch' => false, 'qc' => true, 'min_stock' => 20, 'cost' => 285000],
        ['id' => 5, 'sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'category' => 'Packaging Materials', 'uom' => 'PCS', 'rotation' => \App\Enums\RotationMethod::FIFO, 'batch' => false, 'qc' => false, 'min_stock' => 200, 'cost' => 5500],
    ];
@endphp

<x-layouts.app title="Products & UoM Catalog" activeMenu="products">
    <x-slot:subtitle>Manage SKU master data, rotation policy (FEFO/FIFO), and unit conversions.</x-slot:subtitle>

    <x-slot:actions>
        <x-button :href="route('master.products.create')">
            + Create Product
        </x-button>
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

            @foreach ($products as $prod)
                <tr x-show="(rotation === 'ALL' || rotation === '{{ $prod['rotation']->value }}') && (query === '' || '{{ strtolower($prod['sku'].' '.$prod['name']) }}'.includes(query.toLowerCase()))">
                    <td class="py-3.5 px-5">
                        <a href="{{ route('master.products.show', ['id' => $prod['id']]) }}" class="font-bold text-brand-navy hover:underline">
                            {{ $prod['name'] }}
                        </a>
                        <div class="font-mono text-xs text-slate-600">{{ $prod['sku'] }}</div>
                    </td>
                    <td class="py-3.5 px-5">{{ $prod['category'] }}</td>
                    <td class="py-3.5 px-5 font-mono font-bold">{{ $prod['uom'] }}</td>
                    <td class="py-3.5 px-5">
                        <x-status-badge :status="$prod['rotation']" />
                    </td>
                    <td class="py-3.5 px-5 space-x-1">
                        @if ($prod['batch'])
                            <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[11px] font-bold">Batch/Exp</span>
                        @endif
                        @if ($prod['qc'])
                            <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-[11px] font-bold">QC Req</span>
                        @endif
                        @if (! $prod['batch'] && ! $prod['qc'])
                            <span class="text-xs text-slate-500">Standard</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right font-mono tabular-nums">Rp {{ number_format($prod['cost'], 0, ',', '.') }}</td>
                    <td class="py-3.5 px-5 text-right">
                        <x-button variant="secondary" :href="route('master.products.show', ['id' => $prod['id']])">
                            Detail
                        </x-button>
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</x-layouts.app>
