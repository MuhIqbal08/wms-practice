<x-layouts.app title="Stock Transfers" activeMenu="transfers">
    <x-slot:subtitle>Move inventory between storage bins or across warehouse facilities.</x-slot:subtitle>

    <x-slot:actions>
        @can('create', \App\Models\StockTransfer::class)
            <x-button :href="route('inventory.transfers.create')">+ Create Transfer</x-button>
        @endcan
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Transfer #</th>
                <th class="py-3.5 px-5">Type</th>
                <th class="py-3.5 px-5">Source Warehouse</th>
                <th class="py-3.5 px-5">Destination Warehouse</th>
                <th class="py-3.5 px-5 text-center">Items</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @forelse ($transfers as $trf)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $trf->transfer_number }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$trf->type" /></td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $trf->sourceWarehouse->code }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $trf->destinationWarehouse->code }}</td>
                <td class="py-3.5 px-5 text-center font-bold tabular-nums">{{ $trf->items_count }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$trf->status" /></td>
                <td class="py-3.5 px-5 text-right">
                    @if ($trf->status === \App\Enums\TransferStatus::IN_TRANSIT && $trf->destination_warehouse_id === $currentWarehouseId)
                        <form action="{{ route('inventory.transfers.receive', $trf) }}" method="POST" class="inline">
                            @csrf
                            <x-button type="submit">Receive Stock</x-button>
                        </form>
                    @else
                        <span class="text-xs text-slate-500">-</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7"><x-empty-state title="No stock transfers" description="Create a Bin-to-Bin or Inter-Warehouse transfer to move stock." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
