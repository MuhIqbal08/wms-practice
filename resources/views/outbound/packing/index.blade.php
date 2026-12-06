<x-layouts.app title="Packing &amp; Verification" activeMenu="outbound-packing">
    <x-slot:subtitle>Verify picked items at the packing station and generate Delivery Orders.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">SO Number</th>
                <th class="py-3.5 px-5">Customer</th>
                <th class="py-3.5 px-5 text-center">Line Items</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Action</th>
            </tr>
        </x-slot:head>

        @forelse ($orders as $ord)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $ord->so_number }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $ord->customer_name }}</td>
                <td class="py-3.5 px-5 text-center font-mono font-bold">{{ $ord->items->count() }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$ord->status" /></td>
                <td class="py-3.5 px-5 text-right">
                    @if ($ord->status === \App\Enums\OutboundStatus::PICKED)
                        <x-button :href="route('outbound.packing.pack', $ord)">Pack Order</x-button>
                    @elseif ($ord->deliveryOrders->isNotEmpty())
                        <x-button variant="secondary" :href="route('outbound.shipping.show', $ord->deliveryOrders->first())">View DO</x-button>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5"><x-empty-state title="No orders ready for packing" description="Orders appear here once all pick list items have been picked." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
