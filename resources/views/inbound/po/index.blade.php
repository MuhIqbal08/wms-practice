<x-layouts.app title="Purchase Orders / ASN" activeMenu="inbound-po">
    <x-slot:subtitle>Manage incoming supplier purchase orders and Advanced Shipping Notices.</x-slot:subtitle>

    <x-slot:actions>
        @can('inbound.create')
            <x-button :href="route('inbound.po.create')">+ Create PO / ASN</x-button>
        @endcan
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

            @forelse ($purchaseOrders as $po)
                <tr x-show="(statusFilter === 'ALL' || statusFilter === '{{ $po->status }}') && (search === '' || '{{ strtolower($po->po_number.' '.$po->supplier->name) }}'.includes(search.toLowerCase()))">
                    <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">
                        <a href="{{ route('inbound.po.show', $po) }}" class="hover:underline">{{ $po->po_number }}</a>
                    </td>
                    <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $po->supplier->name }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $po->warehouse->code }}</td>
                    <td class="py-3.5 px-5 font-mono text-xs">{{ $po->expected_date?->toDateString() ?? '-' }}</td>
                    <td class="py-3.5 px-5 text-center tabular-nums font-bold">{{ $po->items_count }}</td>
                    <td class="py-3.5 px-5"><x-status-badge :status="$po->status" /></td>
                    <td class="py-3.5 px-5 text-right space-x-2">
                        <x-button variant="secondary" :href="route('inbound.po.show', $po)">Detail</x-button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7"><x-empty-state title="No purchase orders" description="Create a Purchase Order / ASN to schedule incoming goods." /></td>
                </tr>
            @endforelse
        </x-data-table>
    </div>
</x-layouts.app>
