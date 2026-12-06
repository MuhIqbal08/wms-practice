<x-layouts.app title="Inventory Balances &amp; Batch Explorer" activeMenu="balances">
    <x-slot:subtitle>Real-time bin-level stock snapshot (On-Hand, Allocated, Quarantine, and Available Qty).</x-slot:subtitle>

    <div class="space-y-4">
        <x-filter-bar title="REAL-TIME STOCK BALANCES" :defaultOpen="true">
            <x-slot:filters>
                <form action="{{ route('inventory.balances.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="bal-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">SKU / Name / Batch</label>
                        <input id="bal-search" type="search" name="search" value="{{ request('search') }}" placeholder="SKU or LOT..." class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none">
                    </div>
                    <div>
                        <label for="bal-zone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Zone</label>
                        <select id="bal-zone" name="zone_id" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="">All Zones</option>
                            @foreach ($zones as $zone)
                                <option value="{{ $zone->id }}" @selected((string) request('zone_id') === (string) $zone->id)>{{ $zone->code }} - {{ $zone->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2 sm:col-span-2">
                        <x-button type="submit">Apply Filter</x-button>
                        <x-button variant="secondary" :href="route('inventory.balances.index')">Reset</x-button>
                    </div>
                </form>
            </x-slot:filters>
        </x-filter-bar>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">Bin / Zone</th>
                    <th class="py-3.5 px-5">SKU / Product</th>
                    <th class="py-3.5 px-5">Batch / Expiry</th>
                    <th class="py-3.5 px-5 text-right">On-Hand</th>
                    <th class="py-3.5 px-5 text-right">Allocated</th>
                    <th class="py-3.5 px-5 text-right">Quarantine</th>
                    <th class="py-3.5 px-5 text-right">Available</th>
                </tr>
            </x-slot:head>

            @forelse ($balances as $row)
                @php
                    $isNearExpiry = $row->batch?->expiry_date !== null && $row->batch->expiry_date->lte(today()->addDays(90));
                @endphp
                <tr>
                    <td class="py-3.5 px-5">
                        <div class="font-mono font-bold text-brand-navy">{{ $row->bin->code }}</div>
                        <div class="text-xs text-slate-600">{{ $row->bin->rack->zone->code }} ({{ $row->bin->rack->zone->type->value }})</div>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-slate-800">{{ $row->product->name }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $row->product->sku }}</div>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="font-mono text-xs font-semibold">{{ $row->batch?->batch_number ?? 'NON-BATCH' }}</div>
                        <div class="font-mono text-xs {{ $isNearExpiry ? 'font-bold text-rose-700' : 'text-slate-600' }}">
                            Exp: {{ $row->batch?->expiry_date?->toDateString() ?? '-' }}
                        </div>
                    </td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-semibold">{{ number_format((float) $row->qty_on_hand, 0) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums text-amber-800">{{ number_format((float) $row->qty_allocated, 0) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums text-orange-700">{{ number_format((float) $row->qty_quarantine, 0) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-extrabold text-teal-700">{{ number_format($row->available_qty, 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state title="No stock balances found" description="Try clearing your filters or receiving inbound goods." /></td>
                </tr>
            @endforelse

            <x-slot:pagination>
                {{ $balances->links() }}
            </x-slot:pagination>
        </x-data-table>
    </div>
</x-layouts.app>
