<x-layouts.app title="Immutable Stock Movement Ledger" activeMenu="ledger">
    <x-slot:subtitle>Append-only audit trail of every inventory balance change (before, delta, after).</x-slot:subtitle>

    <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl px-4 py-3 text-xs font-semibold">
        Ledger Integrity Lock: Records in <span class="font-mono font-bold">stock_movements</span> are strictly immutable and cannot be edited or deleted.
    </div>

    <x-filter-bar title="STOCK MOVEMENT LEDGER" :defaultOpen="true">
        <x-slot:filters>
            <form action="{{ route('inventory.ledger.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                <div>
                    <label for="mov-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">SKU / Product</label>
                    <input id="mov-search" type="search" name="search" value="{{ request('search') }}" placeholder="SKU or name..." class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm">
                </div>
                <div>
                    <label for="mov-type" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Movement Type</label>
                    <select id="mov-type" name="movement_type" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white">
                        <option value="">All Types</option>
                        @foreach (\App\Enums\MovementType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(request('movement_type') === $type->value)>{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="mov-from" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Date From</label>
                    <input id="mov-from" type="date" name="date_from" value="{{ request('date_from') }}" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm">
                </div>
                <div>
                    <label for="mov-to" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Date To</label>
                    <input id="mov-to" type="date" name="date_to" value="{{ request('date_to') }}" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm">
                </div>
                <div class="flex items-end gap-2">
                    <x-button type="submit">Filter</x-button>
                    <x-button variant="secondary" :href="route('inventory.ledger.index')">Reset</x-button>
                </div>
            </form>
        </x-slot:filters>
    </x-filter-bar>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Movement #</th>
                <th class="py-3.5 px-5">Timestamp</th>
                <th class="py-3.5 px-5">Type</th>
                <th class="py-3.5 px-5">SKU / Bin</th>
                <th class="py-3.5 px-5 text-right">Before</th>
                <th class="py-3.5 px-5 text-right">Change</th>
                <th class="py-3.5 px-5 text-right">After</th>
                <th class="py-3.5 px-5">Reference / Actor</th>
            </tr>
        </x-slot:head>

        @forelse ($movements as $mov)
            @php
                $delta = (float) $mov->qty_change;
            @endphp
            <tr>
                <td class="py-3.5 px-5 font-mono text-xs font-bold text-brand-navy">{{ $mov->movement_number }}</td>
                <td class="py-3.5 px-5 font-mono text-xs text-slate-600">{{ $mov->created_at->format('Y-m-d H:i') }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$mov->movement_type" /></td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-bold text-slate-800">{{ $mov->product->sku }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $mov->bin->code }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums text-slate-600">{{ number_format((float) $mov->qty_before, 0) }}</td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-bold {{ $delta >= 0 ? 'text-teal-700' : 'text-rose-700' }}">
                    {{ $delta >= 0 ? '+'.number_format($delta, 0) : number_format($delta, 0) }}
                </td>
                <td class="py-3.5 px-5 text-right font-mono tabular-nums font-bold text-brand-navy">{{ number_format((float) $mov->qty_after, 0) }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-semibold text-brand-navy">{{ $mov->reference_type }} #{{ $mov->reference_id }}</div>
                    <div class="text-xs text-slate-600">{{ $mov->creator->name }}</div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8"><x-empty-state title="No stock movements" description="Inventory mutations will appear here automatically." /></td>
            </tr>
        @endforelse

        <x-slot:pagination>
            {{ $movements->links() }}
        </x-slot:pagination>
    </x-data-table>
</x-layouts.app>
