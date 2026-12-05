@props([
    'activeMenu' => 'dashboard',
])

@php
    $navGroups = [
        [
            'key' => 'master',
            'label' => 'Master Data',
            'items' => [
                ['key' => 'warehouses', 'label' => 'Warehouses', 'route' => 'master.warehouses.index'],
                ['key' => 'locations', 'label' => 'Zones, Racks & Bins', 'route' => 'master.bins.index'],
                ['key' => 'products', 'label' => 'Products & UoM', 'route' => 'master.products.index'],
                ['key' => 'suppliers', 'label' => 'Suppliers', 'route' => 'master.suppliers.index'],
                ['key' => 'customers', 'label' => 'Customers', 'route' => 'master.customers.index'],
                ['key' => 'users', 'label' => 'Users & Access', 'route' => 'master.users.index'],
                ['key' => 'roles', 'label' => 'Roles & Permissions', 'route' => 'master.roles.index'],
            ],
        ],
        [
            'key' => 'inbound',
            'label' => 'Inbound',
            'items' => [
                ['key' => 'inbound-po', 'label' => 'Purchase Orders / ASN', 'route' => 'inbound.po.index'],
                ['key' => 'inbound-orders', 'label' => 'Goods Receipts', 'route' => 'inbound.orders.index'],
                ['key' => 'inbound-qc', 'label' => 'QC Inspection', 'route' => 'inbound.qc.index'],
                ['key' => 'inbound-putaway', 'label' => 'Put-away Tasks', 'route' => 'inbound.putaway.index'],
            ],
        ],
        [
            'key' => 'inventory',
            'label' => 'Stock Control',
            'items' => [
                ['key' => 'balances', 'label' => 'Stock Balances', 'route' => 'inventory.balances.index'],
                ['key' => 'ledger', 'label' => 'Stock Ledger', 'route' => 'inventory.ledger.index'],
                ['key' => 'transfers', 'label' => 'Stock Transfers', 'route' => 'inventory.transfers.index'],
                ['key' => 'opnames', 'label' => 'Stock Opname', 'route' => 'inventory.opnames.index'],
                ['key' => 'adjustments', 'label' => 'Stock Adjustments', 'route' => 'inventory.adjustments.index'],
            ],
        ],
        [
            'key' => 'outbound',
            'label' => 'Outbound',
            'items' => [
                ['key' => 'outbound-orders', 'label' => 'Sales Orders', 'route' => 'outbound.orders.index'],
                ['key' => 'outbound-picking', 'label' => 'Pick Lists', 'route' => 'outbound.picking.index'],
                ['key' => 'outbound-packing', 'label' => 'Packing & Verify', 'route' => 'outbound.packing.index'],
                ['key' => 'outbound-shipping', 'label' => 'Shipping & Surat Jalan', 'route' => 'outbound.shipping.index'],
            ],
        ],
    ];
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 w-60 bg-brand-navy text-white flex flex-col transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Sidebar Navigation"
>
    {{-- Brand Header (Mobile Drawer) --}}
    <div class="h-16 flex items-center justify-between px-5 border-b border-white/10 lg:hidden">
        <span class="text-base font-extrabold tracking-tight text-white">Enterprise WMS</span>
        <button
            type="button"
            @click="sidebarOpen = false"
            class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg text-slate-200 hover:bg-brand-navy-hover focus-visible:outline-2 focus-visible:outline-white"
            aria-label="Close navigation menu"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto py-5 space-y-1.5">
        {{-- Dashboard --}}
        @php
            $dashboardHref = \Illuminate\Support\Facades\Route::has('dashboard.index') ? route('dashboard.index') : '#';
            $isDashboardActive = $activeMenu === 'dashboard';
        @endphp
        <a
            href="{{ $dashboardHref }}"
            class="{{ $isDashboardActive
                ? 'ml-3 pl-4 pr-4 py-2.5 bg-white text-brand-navy font-bold rounded-l-xl flex items-center gap-3 text-[13.5px] shadow-xs'
                : 'mx-3 px-3 py-2.5 text-slate-200 hover:bg-brand-navy-hover hover:text-white rounded-lg flex items-center gap-3 text-[13.5px] font-medium transition-colors' }}"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span>Dashboard</span>
        </a>

        {{-- Accordion Module Groups --}}
        @foreach ($navGroups as $group)
            @php
                $groupItemKeys = array_column($group['items'], 'key');
                $isGroupOpen = in_array($activeMenu, $groupItemKeys, true);
            @endphp
            <div x-data="{ open: {{ $isGroupOpen ? 'true' : 'false' }} }" class="space-y-1">
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    class="w-[calc(100%-1.5rem)] mx-3 px-3 py-2.5 text-slate-200 hover:bg-brand-navy-hover hover:text-white rounded-lg flex items-center justify-between text-[13.5px] font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white"
                >
                    <span class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                        <span>{{ $group['label'] }}</span>
                    </span>
                    <svg
                        class="w-4 h-4 transition-transform duration-150"
                        :class="open ? 'rotate-180' : ''"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open" x-cloak class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php
                            $href = \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#';
                            $isActive = $activeMenu === $item['key'];
                        @endphp
                        <a
                            href="{{ $href }}"
                            class="{{ $isActive
                                ? 'ml-3 pl-8 pr-4 py-2 bg-white text-brand-navy font-bold rounded-l-xl flex items-center gap-2 text-[13px] shadow-xs'
                                : 'mx-3 pl-8 pr-3 py-2 text-slate-300 hover:bg-brand-navy-hover hover:text-white rounded-lg flex items-center gap-2 text-[13px] font-medium transition-colors' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- Reports & Audit --}}
        <div class="pt-3 mt-3 border-t border-white/10 space-y-1">
            @php
                $reports = [
                    ['key' => 'reports', 'label' => 'Operational Reports', 'route' => 'reports.index'],
                    ['key' => 'scanner', 'label' => 'Handheld Scanner Mode', 'route' => 'scanner.index'],
                ];
            @endphp
            @foreach ($reports as $report)
                @php
                    $href = \Illuminate\Support\Facades\Route::has($report['route']) ? route($report['route']) : '#';
                    $isActive = $activeMenu === $report['key'];
                @endphp
                <a
                    href="{{ $href }}"
                    class="{{ $isActive
                        ? 'ml-3 pl-4 pr-4 py-2.5 bg-white text-brand-navy font-bold rounded-l-xl flex items-center gap-3 text-[13.5px] shadow-xs'
                        : 'mx-3 px-3 py-2.5 text-slate-200 hover:bg-brand-navy-hover hover:text-white rounded-lg flex items-center gap-3 text-[13.5px] font-medium transition-colors' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ $report['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    {{-- Footer Version Info --}}
    <div class="px-5 py-3 border-t border-white/10 text-[11px] text-slate-300">
        Enterprise WMS v1.0
    </div>
</aside>
