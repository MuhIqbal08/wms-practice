@php
    $tasks = [
        ['id' => 1, 'task' => 'PUT-202612-0001', 'sku' => 'MED-PARA-500', 'product' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-202612-KF01', 'from' => 'Z1-REC-R01-B01', 'recommended' => 'Z3-PIC-R01-B03', 'qty' => 980, 'status' => 'PENDING'],
        ['id' => 2, 'task' => 'PUT-202612-0002', 'sku' => 'MED-AMOX-500', 'product' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-202612-KF02', 'from' => 'Z1-REC-R01-B02', 'recommended' => 'Z3-PIC-R02-B02', 'qty' => 500, 'status' => 'IN_PROGRESS'],
        ['id' => 3, 'task' => 'PUT-202611-0088', 'sku' => 'PKG-BOX-M', 'product' => 'Corrugated Shipping Box Medium', 'batch' => '-', 'from' => 'Z1-REC-R01-B01', 'recommended' => 'Z2-BUL-R01-B01', 'qty' => 400, 'status' => 'COMPLETED'],
    ];
@endphp

<x-layouts.app title="Put-away Tasks" activeMenu="inbound-putaway">
    <x-slot:subtitle>Directed put-away tasks from receiving dock to optimal storage bins.</x-slot:subtitle>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Task Number</th>
                <th class="py-3.5 px-5">SKU / Product</th>
                <th class="py-3.5 px-5">Source Dock Bin</th>
                <th class="py-3.5 px-5">Recommended Storage Bin</th>
                <th class="py-3.5 px-5 text-right">Qty</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Scanner</th>
            </tr>
        </x-slot:head>

        @foreach ($tasks as $task)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $task['task'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $task['product'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $task['sku'] }} ({{ $task['batch'] }})</div>
                </td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $task['from'] }}</td>
                <td class="py-3.5 px-5 font-mono text-xs font-bold text-teal-700">{{ $task['recommended'] }}</td>
                <td class="py-3.5 px-5 text-right font-bold tabular-nums">{{ number_format($task['qty']) }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$task['status']" /></td>
                <td class="py-3.5 px-5 text-right">
                    <x-button :href="route('inbound.putaway.execute', ['id' => $task['id']])">Open Scanner</x-button>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</x-layouts.app>
