<x-layouts.app :title="'Execute Pick List: ' . $pickList->pick_number" activeMenu="outbound-picking">
    <x-slot:subtitle>SO: {{ $pickList->salesOrder->so_number }} | Route ordered by <span class="font-mono font-bold">bins.pick_sequence ASC</span> and FEFO expiry.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.picking.index')">Back to Pick Lists</x-button>
        <x-button :href="route('scanner.picking')">Handheld Scanner</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5 text-center">Route Seq</th>
                <th class="py-3.5 px-5">Bin Location</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Batch &amp; Expiry</th>
                <th class="py-3.5 px-5 text-right">To Pick</th>
                <th class="py-3.5 px-5 text-right">Picked</th>
                <th class="py-3.5 px-5 text-right">Confirm</th>
            </tr>
        </x-slot:head>

        @foreach ($pickList->items as $line)
            @php $remaining = max(0, (float) $line->qty_to_pick - (float) $line->qty_picked); @endphp
            <tr>
                <td class="py-3.5 px-5 text-center font-mono font-bold text-slate-600">#{{ $line->bin->pick_sequence }}</td>
                <td class="py-3.5 px-5 font-mono font-extrabold text-brand-navy">{{ $line->bin->code }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $line->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $line->product->sku }}</div>
                </td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs font-semibold">{{ $line->batch?->batch_number ?? 'NON-BATCH' }}</div>
                    <div class="font-mono text-xs text-rose-700">Exp: {{ $line->batch?->expiry_date?->toDateString() ?? '-' }}</div>
                </td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format((float) $line->qty_to_pick, 0) }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums text-teal-700">{{ number_format((float) $line->qty_picked, 0) }}</td>
                <td class="py-3.5 px-5 text-right">
                    @if ($remaining > 0)
                        <form action="{{ route('outbound.picking.confirm', $pickList) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="pick_list_item_id" value="{{ $line->id }}">
                            <input type="number" step="0.0001" name="qty_picked" value="{{ $remaining }}" class="w-20 h-9 px-2 rounded-lg border border-[#DCE0EC] text-xs font-mono font-bold text-right" required>
                            <x-button type="submit">Pick</x-button>
                        </form>
                    @else
                        <x-status-badge status="COMPLETED" />
                    @endif
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
