<x-layouts.scanner title="HANDHELD SCANNER" :warehouseCode="$currentWarehouseCode ?? 'WH-JKT-01'" :backUrl="route('dashboard.index')">
    <div class="space-y-4">
        <div class="bg-white rounded-xl p-4 border border-border-subtle shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Operator Session</div>
            <div class="text-base font-extrabold text-brand-navy mt-0.5">{{ auth()->user()?->name }}</div>
            <div class="text-xs text-slate-600 mt-0.5">Select a warehouse floor workflow below.</div>
        </div>

        <a
            href="{{ route('scanner.putaway') }}"
            class="block bg-white rounded-2xl p-5 border-2 border-brand-navy/20 hover:border-brand-navy shadow-xs transition-colors"
        >
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-teal-700">Inbound Floor</div>
                    <div class="text-lg font-extrabold text-brand-navy mt-0.5">Directed Put-away</div>
                    <div class="text-xs text-slate-600 mt-1">{{ $pendingPutaways }} pending task(s)</div>
                </div>
                <span class="px-3 py-1.5 rounded-lg bg-brand-navy text-white font-mono text-sm font-bold">GO</span>
            </div>
        </a>

        <a
            href="{{ route('scanner.picking') }}"
            class="block bg-white rounded-2xl p-5 border-2 border-brand-navy/20 hover:border-brand-navy shadow-xs transition-colors"
        >
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-800">Outbound Floor</div>
                    <div class="text-lg font-extrabold text-brand-navy mt-0.5">Guided Route Picking</div>
                    <div class="text-xs text-slate-600 mt-1">{{ $pendingPickLines }} pick line(s) remaining</div>
                </div>
                <span class="px-3 py-1.5 rounded-lg bg-brand-navy text-white font-mono text-sm font-bold">GO</span>
            </div>
        </a>

        <a
            href="{{ $activeOpname ? route('inventory.opnames.count', $activeOpname) : route('inventory.opnames.index') }}"
            class="block bg-white rounded-2xl p-5 border-2 border-brand-navy/20 hover:border-brand-navy shadow-xs transition-colors"
        >
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-rose-700">Inventory Control</div>
                    <div class="text-lg font-extrabold text-brand-navy mt-0.5">Blind Stock Opname</div>
                    <div class="text-xs text-slate-600 mt-1">{{ $activeOpname ? $activeOpname->opname_number : 'No active session' }}</div>
                </div>
                <span class="px-3 py-1.5 rounded-lg bg-brand-navy text-white font-mono text-sm font-bold">GO</span>
            </div>
        </a>
    </div>
</x-layouts.scanner>
