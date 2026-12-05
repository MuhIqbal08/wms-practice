@php
    $purchaseOrders = [
        ['id' => 1, 'po_number' => 'PO-202612-0001', 'supplier' => 'PT Kimia Farma Trading', 'warehouse' => 'WH-JKT-01', 'expected' => '2026-12-06', 'items' => 4, 'status' => \App\Enums\InboundStatus::SCHEDULED],
        ['id' => 2, 'po_number' => 'PO-202612-0002', 'supplier' => 'PT Kalbe Enseval Putra', 'warehouse' => 'WH-JKT-01', 'expected' => '2026-12-07', 'items' => 2, 'status' => \App\Enums\InboundStatus::RECEIVING],
        ['id' => 3, 'po_number' => 'PO-202612-0003', 'supplier' => 'PT Indo Packaging Utama', 'warehouse' => 'WH-SBY-01', 'expected' => '2026-12-08', 'items' => 3, 'status' => \App\Enums\InboundStatus::DRAFT],
        ['id' => 4, 'po_number' => 'PO-202611-0098', 'supplier' => 'PT Kimia Farma Trading', 'warehouse' => 'WH-JKT-01', 'expected' => '2026-11-30', 'items' => 5, 'status' => \App\Enums\InboundStatus::COMPLETED],
    ];
@endphp

<x-layouts.app title="Purchase Orders / ASN" activeMenu="inbound-po">
    <x-slot:subtitle>Manage incoming supplier purchase orders and Advanced Shipping Notices.</x-slot:subtitle>

    <x-slot:actions>
        <x-button :href="route('inbound.po.create')">+ Create PO / ASN</x-button>
    </x-slot:actions>

    <div x-data="{ search: '', statusFilter: 'ALL' }" class="space-y-4">
        <x-filter-bar title="PURCHASE ORDER &amp; ASN LIST">
            <x-slot:filters>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="po-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Search PO / Supplier</label>
                        <input id="po-search" type="search" x-model="search" placeholder="PO-202612..." class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none">
                    </div>
                    <div>
                        <label for="po-status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Status</label>
                        <select id="po-status" x-model="statusFilter" class="w-full min-h-10 px-3.5 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All Statuses</option>
                            @foreach (\App\Enums\InboundStatus::cases() as $st)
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
                    <th class="py-3.5 px-5">PO Number</th>
                    <th class="py-3.5 px-5">Supplier</th>
                    <th class="py-3.5 px-5">Warehouse</th>
                    <th class="py-3.5 px-5">Expected Date</th>
                    <th class="py-3.5 px-5 text-center">Line Items</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
            </x-slot:head>

            @foreach ($purchaseOrders as $po)
                <tr x-show="(statusFilter === 'ALL' || statusFilter === '{{ $po['status']->value }}') && (search === '' || '{{ strtolower($po['po_number'].' '.$po['supplier']) }}'.includes(search.toLowerCase()))">
                    <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">
                        <a href="{{ route('inbound.po.show', ['id' => $po['id']]) }}" class="hover:underline">{{ $po['po_number'] }}</a>
                    </td>
                    <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $po['supplier'] }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $po['warehouse'] }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $po['expected'] }}</td>
                    <td class="py-3.5 px-5 text-center tabular-nums font-bold">{{ $po['items'] }}</td>
                    <td class="py-3.5 px-5"><x-status-badge :status="$po['status']" /></td>
                    <td class="py-3.5 px-5 text-right space-x-2">
                        <x-button variant="secondary" :href="route('inbound.po.show', ['id' => $po['id']])">Detail</x-button>
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</x-layouts.app>
