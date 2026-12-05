@php
    $product = [
        'sku' => 'MED-PARA-500',
        'barcode' => '8990001000001',
        'name' => 'Paracetamol 500mg Tablet',
        'category' => 'Pharmaceuticals',
        'base_uom' => 'PCS',
        'rotation' => \App\Enums\RotationMethod::FEFO,
        'min_stock' => 200,
        'unit_cost' => 1200,
    ];

    $uoms = [
        ['uom_name' => 'BOX', 'factor' => '12.0000', 'barcode' => '8990002000001'],
        ['uom_name' => 'CTN', 'factor' => '144.0000', 'barcode' => '8990003000001'],
    ];

    $batches = [
        ['batch' => 'LOT-MED-PARA-500-A', 'mfg' => '2026-08-05', 'exp' => '2027-02-05', 'bin' => 'Z3-PIC-R01-B01', 'on_hand' => 150, 'allocated' => 30],
        ['batch' => 'LOT-MED-PARA-500-B', 'mfg' => '2026-11-05', 'exp' => '2028-02-05', 'bin' => 'Z2-BUL-R01-B01', 'on_hand' => 200, 'allocated' => 0],
    ];
@endphp

<x-layouts.app title="Product Detail" activeMenu="products">
    <x-slot:subtitle>
        <span class="font-mono font-bold text-brand-navy">{{ $product['sku'] }}</span> - {{ $product['name'] }}
    </x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.products.index')">Back to Catalog</x-button>
    </x-slot:actions>

    <div x-data="{ tab: 'overview' }" class="space-y-5">
        {{-- Tabs --}}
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
                UoM Conversions (2)
            </button>
            <button
                type="button"
                @click="tab = 'batches'"
                :class="tab === 'batches' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Batches &amp; Stock (2)
            </button>
        </div>

        {{-- Overview Tab --}}
        <div x-show="tab === 'overview'" class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">SKU</div>
                <div class="font-mono font-bold text-brand-navy mt-1">{{ $product['sku'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Barcode</div>
                <div class="font-mono font-bold text-slate-800 mt-1">{{ $product['barcode'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Base UoM</div>
                <div class="font-bold text-slate-800 mt-1">{{ $product['base_uom'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Rotation Policy</div>
                <div class="mt-1"><x-status-badge :status="$product['rotation']" /></div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Category</div>
                <div class="font-semibold text-slate-800 mt-1">{{ $product['category'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Min. Stock Alert</div>
                <div class="font-mono font-bold text-slate-800 mt-1">{{ number_format($product['min_stock']) }} {{ $product['base_uom'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Unit Cost</div>
                <div class="font-mono font-bold text-slate-800 mt-1">Rp {{ number_format($product['unit_cost'], 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- UoMs Tab --}}
        <div x-show="tab === 'uoms'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">Packaging UoM</th>
                        <th class="py-3.5 px-5 text-right">Conversion Factor (Base: PCS)</th>
                        <th class="py-3.5 px-5">Package Barcode</th>
                    </tr>
                </x-slot:head>
                @foreach ($uoms as $uom)
                    <tr>
                        <td class="py-3.5 px-5 font-bold text-brand-navy">{{ $uom['uom_name'] }}</td>
                        <td class="py-3.5 px-5 text-right font-mono tabular-nums">{{ $uom['factor'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $uom['barcode'] }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        {{-- Batches Tab --}}
        <div x-show="tab === 'batches'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">Batch Number</th>
                        <th class="py-3.5 px-5">Mfg Date</th>
                        <th class="py-3.5 px-5">Expiry Date</th>
                        <th class="py-3.5 px-5">Bin Location</th>
                        <th class="py-3.5 px-5 text-right">On-Hand</th>
                        <th class="py-3.5 px-5 text-right">Allocated</th>
                        <th class="py-3.5 px-5 text-right">Available</th>
                    </tr>
                </x-slot:head>
                @foreach ($batches as $batch)
                    <tr>
                        <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $batch['batch'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $batch['mfg'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-rose-700">{{ $batch['exp'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $batch['bin'] }}</td>
                        <td class="py-3.5 px-5 text-right tabular-nums">{{ number_format($batch['on_hand']) }}</td>
                        <td class="py-3.5 px-5 text-right tabular-nums text-amber-800">{{ number_format($batch['allocated']) }}</td>
                        <td class="py-3.5 px-5 text-right font-bold tabular-nums text-teal-700">{{ number_format($batch['on_hand'] - $batch['allocated']) }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-layouts.app>
