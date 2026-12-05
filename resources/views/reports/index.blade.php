@php
    $agingRows = [
        ['sku' => 'MED-INSU-100', 'name' => 'Insulin Glargine Pen 100IU', 'batch' => 'LOT-MED-INSU-100-A', 'exp' => '2027-01-10', 'days_left' => 36, 'qty' => 150, 'bucket' => '0-60 Days (Critical)'],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-MED-AMOX-500-A', 'exp' => '2027-01-20', 'days_left' => 46, 'qty' => 150, 'bucket' => '0-60 Days (Critical)'],
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'exp' => '2027-02-05', 'days_left' => 62, 'qty' => 150, 'bucket' => '61-90 Days (Warning)'],
        ['sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'batch' => 'LOT-DEV-MASK-N95-B', 'exp' => '2028-02-05', 'days_left' => 427, 'qty' => 200, 'bucket' => '> 180 Days (Healthy)'],
    ];

    $velocityRows = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'outbound_30d' => 2450, 'turns' => '8.2x', 'class' => 'FAST MOVING'],
        ['sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'outbound_30d' => 1800, 'turns' => '6.4x', 'class' => 'FAST MOVING'],
        ['sku' => 'DEV-THERM-IR', 'name' => 'Infrared Forehead Thermometer', 'outbound_30d' => 14, 'turns' => '0.4x', 'class' => 'SLOW MOVING'],
    ];

    $valuationRows = [
        ['category' => 'Pharmaceuticals', 'skus' => 5, 'qty' => 1850, 'value' => 38450000],
        ['category' => 'Medical Devices & Consumables', 'skus' => 5, 'qty' => 2400, 'value' => 21600000],
        ['category' => 'Fast Moving Consumer Goods', 'skus' => 2, 'qty' => 640, 'value' => 4320000],
        ['category' => 'Packaging Materials', 'skus' => 4, 'qty' => 1200, 'value' => 2397000],
    ];
@endphp

<x-layouts.app title="Operational Reports" activeMenu="reports">
    <x-slot:subtitle>Stock Aging (FEFO), Fast/Slow Moving Analysis, and Inventory Valuation.</x-slot:subtitle>

    <div x-data="{ tab: 'aging' }" class="space-y-6">
        {{-- Summary KPIs --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <x-kpi-card value="Rp 66,767,000" label="Total Inventory Valuation (WH-JKT-01)" color="slate" />
            <x-kpi-card value="300 PCS" label="Near-Expiry Stock (< 60 Days)" color="rose" />
            <x-kpi-card value="6.8x" label="Average Monthly Stock Turnover" color="teal" />
        </div>

        {{-- Report Tabs --}}
        <div class="flex flex-wrap gap-2 border-b border-border-subtle pb-3">
            <button
                type="button"
                @click="tab = 'aging'"
                :class="tab === 'aging' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Stock Aging / FEFO
            </button>
            <button
                type="button"
                @click="tab = 'velocity'"
                :class="tab === 'velocity' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Fast / Slow Moving
            </button>
            <button
                type="button"
                @click="tab = 'valuation'"
                :class="tab === 'valuation' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Inventory Valuation
            </button>
        </div>

        {{-- Tab 1: Stock Aging / FEFO --}}
        <div x-show="tab === 'aging'">
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">SKU / Product</th>
                        <th class="py-3.5 px-5">Batch Number</th>
                        <th class="py-3.5 px-5">Expiry Date</th>
                        <th class="py-3.5 px-5 text-right">Days Remaining</th>
                        <th class="py-3.5 px-5 text-right">Qty</th>
                        <th class="py-3.5 px-5">Aging Bucket</th>
                    </tr>
                </x-slot:head>
                @foreach ($agingRows as $row)
                    <tr>
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-brand-navy">{{ $row['name'] }}</div>
                            <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                        </td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $row['batch'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs font-bold">{{ $row['exp'] }}</td>
                        <td class="py-3.5 px-5 text-right font-mono font-bold tabular-nums {{ $row['days_left'] <= 60 ? 'text-rose-700' : 'text-slate-700' }}">
                            {{ $row['days_left'] }} d
                        </td>
                        <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($row['qty']) }}</td>
                        <td class="py-3.5 px-5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $row['days_left'] <= 60 ? 'bg-rose-50 text-rose-700 border-rose-200' : ($row['days_left'] <= 90 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-teal-50 text-teal-700 border-teal-200') }}">
                                {{ $row['bucket'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        {{-- Tab 2: Fast / Slow Moving --}}
        <div x-show="tab === 'velocity'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">SKU / Product</th>
                        <th class="py-3.5 px-5 text-right">30-Day Outbound Qty</th>
                        <th class="py-3.5 px-5 text-right">Turnover Ratio</th>
                        <th class="py-3.5 px-5">Classification</th>
                    </tr>
                </x-slot:head>
                @foreach ($velocityRows as $row)
                    <tr>
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-brand-navy">{{ $row['name'] }}</div>
                            <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                        </td>
                        <td class="py-3.5 px-5 text-right font-mono font-bold tabular-nums">{{ number_format($row['outbound_30d']) }}</td>
                        <td class="py-3.5 px-5 text-right font-mono font-bold text-brand-navy">{{ $row['turns'] }}</td>
                        <td class="py-3.5 px-5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $row['class'] === 'FAST MOVING' ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                {{ $row['class'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        {{-- Tab 3: Inventory Valuation --}}
        <div x-show="tab === 'valuation'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">Product Category</th>
                        <th class="py-3.5 px-5 text-center">SKU Count</th>
                        <th class="py-3.5 px-5 text-right">Total Base Qty</th>
                        <th class="py-3.5 px-5 text-right">Total Asset Value (IDR)</th>
                    </tr>
                </x-slot:head>
                @foreach ($valuationRows as $row)
                    <tr>
                        <td class="py-3.5 px-5 font-bold text-brand-navy">{{ $row['category'] }}</td>
                        <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $row['skus'] }}</td>
                        <td class="py-3.5 px-5 text-right font-mono tabular-nums">{{ number_format($row['qty']) }}</td>
                        <td class="py-3.5 px-5 text-right font-mono font-extrabold tabular-nums text-brand-navy">
                            Rp {{ number_format($row['value'], 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-layouts.app>
