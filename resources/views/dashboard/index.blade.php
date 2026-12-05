@php
    $kpis = [
        ['value' => '+120', 'label' => 'Total Active Bins', 'color' => 'amber', 'icon' => 'bins'],
        ['value' => '450', 'label' => 'Total Active SKUs', 'color' => 'blue', 'icon' => 'skus'],
        ['value' => '28,450', 'label' => 'Total Available Stock', 'color' => 'teal', 'icon' => 'stock'],
        ['value' => '18+', 'label' => 'Active Suppliers', 'color' => 'orange', 'icon' => 'suppliers'],
        ['value' => '+13', 'label' => 'Pending Inbound (ASN)', 'color' => 'rose', 'icon' => 'inbound'],
        ['value' => 'Rp 66.7M', 'label' => 'Total Inventory Value', 'color' => 'slate', 'icon' => 'value'],
        ['value' => '50', 'label' => 'Outbound Orders Today', 'color' => 'purple', 'icon' => 'outbound'],
        ['value' => '12', 'label' => 'Low Stock / Near-Expiry', 'color' => 'rose', 'icon' => 'alert'],
    ];

    $alerts = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'bin' => 'Z3-PIC-R01-B01', 'available' => 120, 'min' => 200, 'expiry' => '2027-02-05', 'status' => 'LOW_STOCK'],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-MED-AMOX-500-A', 'bin' => 'Z3-PIC-R01-B02', 'available' => 45, 'min' => 150, 'expiry' => '2027-01-20', 'status' => 'NEAR_EXPIRY'],
        ['sku' => 'MED-INSU-100', 'name' => 'Insulin Glargine Pen 100IU', 'batch' => 'LOT-MED-INSU-100-A', 'bin' => 'Z3-PIC-R02-B01', 'available' => 18, 'min' => 40, 'expiry' => '2027-01-10', 'status' => 'NEAR_EXPIRY'],
        ['sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'batch' => 'LOT-DEV-MASK-N95-A', 'bin' => 'Z2-BUL-R01-B03', 'available' => 320, 'min' => 500, 'expiry' => '2028-06-15', 'status' => 'LOW_STOCK'],
        ['sku' => 'PKG-BUBL-50', 'name' => 'Bubble Wrap Roll 50m', 'batch' => 'NON-BATCH', 'bin' => 'Z2-BUL-R02-B02', 'available' => 12, 'min' => 30, 'expiry' => '-', 'status' => 'LOW_STOCK'],
    ];
@endphp

<x-layouts.app title="Dashboard" activeMenu="dashboard" currentWarehouse="WH-JKT-01">
    <x-slot:subtitle>
        Active Warehouse: <span class="font-mono font-bold text-brand-navy">WH-JKT-01</span> (Jakarta Central Distribution Hub)
    </x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.warehouses.show', ['id' => 1])">
            View Bin Map
        </x-button>
        <x-button :href="route('master.products.create')">
            + New SKU
        </x-button>
    </x-slot:actions>

    {{-- 2x4 KPI Grid --}}
    <section aria-label="Warehouse Key Performance Indicators" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($kpis as $kpi)
            <x-kpi-card :value="$kpi['value']" :label="$kpi['label']" :color="$kpi['color']">
                <x-slot:icon>
                    @switch($kpi['icon'])
                        @case('bins')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            @break
                        @case('skus')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" /></svg>
                            @break
                        @case('stock')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            @break
                        @case('suppliers')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            @break
                        @case('inbound')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            @break
                        @case('value')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            @break
                        @case('outbound')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                            @break
                        @default
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    @endswitch
                </x-slot:icon>
            </x-kpi-card>
        @endforeach
    </section>

    {{-- Critical Watchlist Table --}}
    <section
        x-data="{ search: '', alertFilter: 'ALL' }"
        class="space-y-3"
        aria-label="Low Stock and Near Expiry Alert List"
    >
        <x-filter-bar title="LOW STOCK & NEAR-EXPIRY ALERT LIST">
            <x-slot:filters>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="alert-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Search SKU / Product</label>
                        <input
                            id="alert-search"
                            type="search"
                            x-model="search"
                            placeholder="e.g. Paracetamol or MED-PARA"
                            class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/15"
                        >
                    </div>
                    <div>
                        <label for="alert-type" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Alert Type</label>
                        <select
                            id="alert-type"
                            x-model="alertFilter"
                            class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/15"
                        >
                            <option value="ALL">All Alerts</option>
                            <option value="LOW_STOCK">Low Stock Only</option>
                            <option value="NEAR_EXPIRY">Near-Expiry Only</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <x-button variant="secondary" @click="search = ''; alertFilter = 'ALL'">
                            Reset Filters
                        </x-button>
                    </div>
                </div>
            </x-slot:filters>
        </x-filter-bar>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">SKU / Product Name</th>
                    <th class="py-3.5 px-5">Batch Number</th>
                    <th class="py-3.5 px-5">Bin Location</th>
                    <th class="py-3.5 px-5 text-right">Available Qty</th>
                    <th class="py-3.5 px-5 text-right">Min. Threshold</th>
                    <th class="py-3.5 px-5">Expiry Date</th>
                    <th class="py-3.5 px-5">Status</th>
                </tr>
            </x-slot:head>

            @foreach ($alerts as $row)
                <tr
                    x-show="(alertFilter === 'ALL' || alertFilter === '{{ $row['status'] }}') && (search === '' || '{{ strtolower($row['sku'].' '.$row['name']) }}'.includes(search.toLowerCase()))"
                >
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-brand-navy">{{ $row['name'] }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                    </td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $row['batch'] }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs font-semibold text-brand-navy">{{ $row['bin'] }}</td>
                    <td class="py-3.5 px-5 text-right font-bold tabular-nums text-rose-700">{{ number_format($row['available']) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums text-slate-600">{{ number_format($row['min']) }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $row['expiry'] }}</td>
                    <td class="py-3.5 px-5">
                        <x-status-badge :status="$row['status']" />
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </section>
</x-layouts.app>
