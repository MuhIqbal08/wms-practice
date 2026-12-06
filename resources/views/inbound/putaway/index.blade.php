<x-layouts.app title="Put-away Tasks" activeMenu="inbound-putaway">
    <x-slot:subtitle>Directed put-away tasks from receiving dock to optimal storage bins.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Task Number</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Source Dock Bin</th>
                <th class="py-3.5 px-5">Destination Bin</th>
                <th class="py-3.5 px-5 text-right">Qty</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Scanner</th>
            </tr>
        </x-slot:head>

        @forelse ($tasks as $task)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $task->task_number }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $task->product->name }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $task->product->sku }} ({{ $task->batch?->batch_number ?? 'NON-BATCH' }})</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $task->sourceBin->code }}</td>
                <td class="py-3.5 px-5 font-mono text-xs font-bold text-teal-700">{{ $task->destinationBin?->code ?? 'Pending Selection' }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format((float) $task->qty_to_putaway, 0) }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$task->status" /></td>
                <td class="py-3.5 px-5 text-right">
                    @can('execute', $task)
                        @if ($task->status !== 'COMPLETED')
                            <x-button :href="route('inbound.putaway.execute', $task)">Open Scanner</x-button>
                        @else
                            <span class="text-xs text-slate-500 font-medium">Completed</span>
                        @endif
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7"><x-empty-state title="No put-away tasks" description="Put-away tasks appear automatically after receiving or QC release." /></td>
            </tr>
        @endforelse
    </x-data-table>
</x-layouts.app>
