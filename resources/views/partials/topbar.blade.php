@props([
    'currentWarehouse' => $currentWarehouseCode ?? 'WH-JKT-01',
    'notificationCount' => 0,
])

@php
    $authUser = auth()->user();
    $displayName = $authUser?->name ?? 'Guest User';
    $displayRole = $authUser?->getRoleNames()->first() ?? 'OPERATOR';
    $warehousesList = $accessibleWarehouses ?? collect();
    $activeWarehouseId = $currentWarehouseModel?->id ?? null;
@endphp

<header class="sticky top-0 z-30 h-16 bg-white border-b border-border-subtle flex items-center justify-between px-4 lg:px-6 gap-4">
    {{-- Left: Mobile Menu Button + Brand --}}
    <div class="flex items-center gap-3 lg:w-56 shrink-0">
        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden min-h-11 min-w-11 inline-flex items-center justify-center rounded-lg text-brand-navy hover:bg-input-surface focus-visible:outline-2 focus-visible:outline-brand-navy"
            aria-label="Open navigation menu"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <a
            href="{{ route('dashboard.index') }}"
            class="flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-brand-navy rounded-lg"
        >
            <span class="w-9 h-9 rounded-full bg-brand-navy text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                W
            </span>
            <span class="text-base font-extrabold tracking-tight text-brand-navy hidden sm:inline">
                Enterprise WMS
            </span>
        </a>
    </div>

    {{-- Center-Left: Global Quick Search --}}
    <div class="flex-1 max-w-md hidden md:block">
        <form action="{{ route('master.products.index') }}" method="GET" class="relative">
            <label for="global-search" class="sr-only">Global search</label>
            <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input
                id="global-search"
                type="search"
                name="q"
                placeholder="Search SKU, Batch, PO, or SO..."
                class="w-full h-10 pl-10 pr-4 rounded-lg bg-input-surface border border-transparent text-sm text-slate-800 placeholder:text-slate-500 focus:bg-white focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/15"
            >
        </form>
    </div>

    {{-- Center-Right: Quick Links --}}
    <nav class="hidden xl:flex items-center gap-5 text-[13px] font-semibold text-slate-700" aria-label="Quick links">
        <a href="{{ route('master.products.index') }}" class="hover:text-brand-navy transition-colors">Products</a>
        <a href="{{ route('inbound.orders.index') }}" class="hover:text-brand-navy transition-colors">Inbound</a>
        <a href="{{ route('outbound.orders.index') }}" class="hover:text-brand-navy transition-colors">Outbound</a>
        <a href="{{ route('reports.stock-card') }}" class="hover:text-brand-navy transition-colors">Stock Card</a>
    </nav>

    {{-- Right: Warehouse Switcher, Notifications, Profile --}}
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        {{-- Warehouse Context Switcher --}}
        <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                class="min-h-10 px-3 py-1.5 rounded-lg bg-input-surface hover:bg-table-header text-brand-navy text-xs font-bold inline-flex items-center gap-2 transition-colors focus-visible:outline-2 focus-visible:outline-brand-navy"
            >
                <span class="w-2 h-2 rounded-full bg-teal-600" aria-hidden="true"></span>
                <span class="font-mono">{{ $currentWarehouse }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div
                x-show="open"
                x-cloak
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-border-subtle py-1.5 z-50"
            >
                <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    Switch Active Warehouse
                </div>
                @foreach ($warehousesList as $wh)
                    <form action="{{ route('warehouse.switch') }}" method="POST">
                        @csrf
                        <input type="hidden" name="warehouse_id" value="{{ $wh->id }}">
                        <button
                            type="submit"
                            class="w-full text-left flex items-center justify-between px-3 py-2 text-xs font-semibold {{ $wh->id === $activeWarehouseId ? 'bg-table-header text-brand-navy' : 'text-slate-700 hover:bg-input-surface' }}"
                        >
                            <span class="font-mono">{{ $wh->code }}</span>
                            @if ($wh->id === $activeWarehouseId)
                                <span class="text-[11px] font-bold text-teal-700">Active</span>
                            @endif
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        {{-- User Profile Menu --}}
        <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                class="flex items-center gap-2.5 p-1 rounded-lg hover:bg-input-surface focus-visible:outline-2 focus-visible:outline-brand-navy"
                aria-label="User menu"
            >
                <span class="w-9 h-9 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($displayName, 0, 2)) }}
                </span>
                <span class="hidden sm:block text-left">
                    <span class="block text-xs font-bold text-slate-800 leading-tight">{{ $displayName }}</span>
                    <span class="block text-[11px] font-medium text-slate-600 leading-tight">{{ $displayRole }}</span>
                </span>
            </button>

            <div
                x-show="open"
                x-cloak
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-border-subtle py-1.5 z-50 text-xs"
            >
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
