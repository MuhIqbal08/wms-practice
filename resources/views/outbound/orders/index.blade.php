@php
    $orders = [
        ['id' => 1, 'so_number' => 'SO-202612-0010', 'customer' => 'RSUP Cipto Mangunkusumo', 'warehouse' => 'WH-JKT-01', 'ship_date' => '2026-12-06', 'items' => 3, 'status' => \App\Enums\OutboundStatus::ALLOCATED],
        ['id' => 2, 'so_number' => 'SO-202612-0011', 'customer' => 'Apotek Sehat Sentosa', 'warehouse' => 'WH-JKT-01', 'ship_date' => '2026-12-06', 'items' => 2, 'status' => \App\Enums\OutboundStatus::PICKING],
        ['id' => 3, 'so_number' => 'SO-202612-0012', 'customer' => 'RSUD Dr. Soetomo', 'warehouse' => 'WH-SBY-01', 'ship_date' => '2026-12-07', 'items' => 4, 'status' => \App\Enums\OutboundStatus::DRAFT],
        ['id' => 4, 'so_number' => 'SO-202611-0190', 'customer' => 'RSUP Cipto Mangunkusumo', 'warehouse' => 'WH-JKT-01', 'ship_date' => '2026-11-30', 'items' => 5, 'status' => \App\Enums\OutboundStatus::SHIPPED],
    ];
@endphp

<x-layouts.app title="Sales Orders &amp; Stock Allocation" activeMenu="outbound-orders">
    <x-slot:subtitle>Manage customer delivery requests and FEFO/FIFO stock reservations.</x-slot:subtitle>

    <x-slot:actions>
        <x-button :href="route('outbound.orders.create')">+ Create Sales Order</x-button>
    </x-slot:actions>

    <div x-data="{ search: '', statusFilter: 'ALL' }" class="space-y-4">
        <x-filter-bar title="OUTBOUND SALES ORDERS">
            <x-slot:filters>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="so-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Search SO / Customer</label>
                        <input id="so-search" type="search" x-model="search" placeholder="SO-202612..." class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none">
                    </div>
                    <div>
                        <label for="so-status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Status</label>
                        <select id="so-status" x-model="statusFilter" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All Statuses</option>
                            @foreach (\App\Enums\OutboundStatus::cases() as $st)
                                <option value="{{ $st->value }}">{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <x-button variant="secondary" @click="search = ''; statusFilter = 'ALL'">Reset</x-button>
                    </div>
                </div>
            </x-slot:filters>
        </x-filter-bar>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">SO Number</th>
                    <th class="py-3.5 px-5">Customer</th>
                    <th class="py-3.5 px-5">Warehouse</th>
                    <th class="py-3.5 px-5">Requested Ship Date</th>
                    <th class="py-3.5 px-5 text-center">Items</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
            </x-slot:head>

            @foreach ($orders as $so)
                <tr x-show="(statusFilter === 'ALL' || statusFilter === '{{ $so['status']->value }}') && (search === '' || '{{ strtolower($so['so_number'].' '.$so['customer']) }}'.includes(search.toLowerCase()))">
                    <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">
                        <a href="{{ route('outbound.orders.show', ['id' => $so['id']]) }}" class="hover:underline">{{ $so['so_number'] }}</a>
                    </td>
                    <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $so['customer'] }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $so['warehouse'] }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $so['ship_date'] }}</td>
                    <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $so['items'] }}</td>
                    <td class="py-3.5 px-5"><x-status-badge :status="$so['status']" /></td>
                    <td class="py-3.5 px-5 text-right">
                        <x-button variant="secondary" :href="route('outbound.orders.show', ['id' => $so['id']])">Detail</x-button>
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</x-layouts.app>
