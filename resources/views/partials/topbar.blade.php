@props([
    'currentWarehouse' => 'WH-JKT-01',
    'warehouses' => ['WH-JKT-01', 'WH-SBY-01'],
    'notificationCount' => 3,
    'userName' => 'Warehouse Manager',
    'userRole' => 'WAREHOUSE_MANAGER',
])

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
            href="{{ \Illuminate\Support\Facades\Route::has('dashboard.index') ? route('dashboard.index') : '#' }}"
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
        <form action="#" method="GET" class="relative">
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
        <a href="{{ \Illuminate\Support\Facades\Route::has('master.products.index') ? route('master.products.index') : '#' }}" class="hover:text-brand-navy transition-colors">Products</a>
        <a href="{{ \Illuminate\Support\Facades\Route::has('inbound.orders.index') ? route('inbound.orders.index') : '#' }}" class="hover:text-brand-navy transition-colors">Inbound</a>
        <a href="{{ \Illuminate\Support\Facades\Route::has('outbound.orders.index') ? route('outbound.orders.index') : '#' }}" class="hover:text-brand-navy transition-colors">Outbound</a>
        <a href="{{ \Illuminate\Support\Facades\Route::has('reports.stock-card') ? route('reports.stock-card') : '#' }}" class="hover:text-brand-navy transition-colors">Stock Card</a>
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
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-border-subtle py-1.5 z-50"
            >
                <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    Active Warehouse
                </div>
                @foreach ($warehouses as $wh)
                    <a
                        href="#"
                        @click="open = false"
                        class="flex items-center justify-between px-3 py-2 text-xs font-semibold {{ $wh === $currentWarehouse ? 'bg-table-header text-brand-navy' : 'text-slate-700 hover:bg-input-surface' }}"
                    >
                        <span class="font-mono">{{ $wh }}</span>
                        @if ($wh === $currentWarehouse)
                            <span class="text-[11px] font-bold text-teal-700">Active</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Notification Bell --}}
        <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                class="relative min-h-10 min-w-10 inline-flex items-center justify-center rounded-lg text-slate-700 hover:bg-input-surface focus-visible:outline-2 focus-visible:outline-brand-navy"
                aria-label="Notifications"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                @if ($notificationCount > 0)
                    <span class="absolute top-1.5 right-1.5 min-w-4 h-4 px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                        {{ $notificationCount }}
                    </span>
                @endif
            </button>

            <div
                x-show="open"
                x-cloak
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-lg border border-border-subtle py-2 z-50"
            >
                <div class="px-4 py-2 border-b border-border-subtle flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-navy">Alerts</span>
                    <span class="text-[11px] font-semibold text-rose-700">{{ $notificationCount }} Unread</span>
                </div>
                <div class="divide-y divide-border-subtle text-xs">
                    <a href="#" class="block px-4 py-2.5 hover:bg-input-surface">
                        <p class="font-semibold text-slate-800">Low Stock Alert: MED-PARA-500</p>
                        <p class="text-slate-600 mt-0.5">Available qty below minimum threshold.</p>
                    </a>
                    <a href="#" class="block px-4 py-2.5 hover:bg-input-surface">
                        <p class="font-semibold text-slate-800">Near-Expiry Batch Warning</p>
                        <p class="text-slate-600 mt-0.5">2 batches expiring within 60 days.</p>
                    </a>
                </div>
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
                    {{ strtoupper(substr($userName, 0, 2)) }}
                </span>
                <span class="hidden sm:block text-left">
                    <span class="block text-xs font-bold text-slate-800 leading-tight">{{ $userName }}</span>
                    <span class="block text-[11px] font-medium text-slate-600 leading-tight">{{ $userRole }}</span>
                </span>
            </button>

            <div
                x-show="open"
                x-cloak
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-border-subtle py-1.5 z-50 text-xs"
            >
                <a href="#" class="block px-4 py-2 font-semibold text-slate-700 hover:bg-input-surface">Profile Settings</a>
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 font-semibold text-rose-700 hover:bg-rose-50">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
