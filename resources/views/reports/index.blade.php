<x-layouts.app title="Operational Reports" activeMenu="reports">
    <x-slot:subtitle>Stock Aging (FEFO), Fast/Slow Moving Analysis, and Inventory Valuation.</x-slot:subtitle>

    <div x-data="{ tab: 'aging' }" class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <x-kpi-card :value="'Rp ' . number_format($totalValuation, 0, ',', '.')" label="Total Inventory Valuation" color="slate" />
            <x-kpi-card :value="number_format($nearExpiryQty, 0) . ' PCS'" label="Near-Expiry Stock (<= 60 Days)" color="rose" />
            <x-kpi-card :value="count($agingRows) . ' Batches'" label="Active Tracked Batches" color="teal" />
        </div>

        <div class="flex flex-wrap gap-2 border-b border-border-subtle pb-3">
            <button
                type="button"
                @click="tab = 'aging'"
                :class="tab === 'aging' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Stock Aging / FEFO ({{ count($agingRows) }})
            </button>
            <button
                type="button"
                @click="tab = 'velocity'"
                :class="tab === 'velocity' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Fast / Slow Moving ({{ count($velocityRows) }})
            </button>
            <button
                type="button"
                @click="tab = 'valuation'"
                :class="tab === 'valuation' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-border-subtle hover:bg-slate-50'"
                class="min-h-10 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-colors"
            >
                Inventory Valuation ({{ count($valuationRows) }})
            </button>
        </div>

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
                @forelse ($agingRows as $row)
                    <tr>
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-brand-navy">{{ $row['name'] }}</div>
                            <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                        </td>
                        <td class="py-3.5 px-5 font-mono text-xs">{{ $row['batch'] }}</td>
                        <td class="py-3.5 px-5 font-mono text-xs font-bold">{{ $row['exp'] }}</td>
                        <td class="py-3.5 px-5 text-right font-mono font-bold tabular-nums {{ ($row['days_left'] ?? 999) <= 60 ? 'text-rose-700' : 'text-slate-700' }}">
                            {{ $row['days_left'] }} d
                        </td>
                        <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($row['qty'], 0) }}</td>
                        <td class="py-3.5 px-5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ ($row['days_left'] ?? 999) <= 60 ? 'bg-rose-50 text-rose-700 border-rose-200' : (($row['days_left'] ?? 999) <= 90 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-teal-50 text-teal-700 border-teal-200') }}">
                                {{ $row['bucket'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-empty-state title="No batch-tracked stock" description="No active batch balances found in this warehouse." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

        <div x-show="tab === 'velocity'" x-cloak>
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="py-3.5 px-5">SKU / Product</th>
                        <th class="py-3.5 px-5 text-right">30-Day Outbound Qty</th>
                        <th class="py-3.5 px-5">Classification</th>
                    </tr>
                </x-slot:head>
                @forelse ($velocityRows as $row)
                    <tr>
                        <td class="py-3.5 px-5">
                            <div class="font-bold text-brand-navy">{{ $row['name'] }}</div>
                            <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                        </td>
                        <td class="py-3.5 px-5 text-right font-mono font-bold tabular-nums">{{ number_format($row['outbound_30d'], 0) }}</td>
                        <td class="py-3.5 px-5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $row['class'] === 'FAST MOVING' ? 'bg-teal-50 text-teal-700 border-teal-200' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                {{ $row['class'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3"><x-empty-state title="No outbound shipments in last 30 days" description="Shipped sales orders will populate SKU velocity metrics here." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>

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
                @forelse ($valuationRows as $row)
                    <tr>
                        <td class="py-3.5 px-5 font-bold text-brand-navy">{{ $row['category'] }}</td>
                        <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $row['skus'] }}</td>
                        <td class="py-3.5 px-5 text-right font-mono tabular-nums">{{ number_format($row['qty'], 0) }}</td>
                        <td class="py-3.5 px-5 text-right font-mono font-extrabold tabular-nums text-brand-navy">
                            Rp {{ number_format($row['value'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"><x-empty-state title="No stock valuation data" description="No positive inventory balances found." /></td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>
    </div>
</x-layouts.app>
