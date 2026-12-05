@php
    $balances = [
        ['warehouse' => 'WH-JKT-01', 'zone' => 'PICK_FACE', 'bin' => 'Z3-PIC-R01-B01', 'sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-A', 'exp' => '2027-02-05', 'fefo' => 'NEAR_EXPIRY', 'on_hand' => 150, 'allocated' => 30, 'quarantine' => 0],
        ['warehouse' => 'WH-JKT-01', 'zone' => 'BULK_STORAGE', 'bin' => 'Z2-BUL-R01-B01', 'sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'batch' => 'LOT-MED-PARA-500-B', 'exp' => '2028-02-05', 'fefo' => 'HEALTHY', 'on_hand' => 200, 'allocated' => 0, 'quarantine' => 0],
        ['warehouse' => 'WH-JKT-01', 'zone' => 'QUARANTINE', 'bin' => 'Z4-QUA-R01-B01', 'sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'batch' => 'LOT-202612-KF02', 'exp' => '2028-06-15', 'fefo' => 'HEALTHY', 'on_hand' => 0, 'allocated' => 0, 'quarantine' => 500],
        ['warehouse' => 'WH-SBY-01', 'zone' => 'PICK_FACE', 'bin' => 'Z3-PIC-R01-B02', 'sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'batch' => 'LOT-DEV-MASK-N95-A', 'exp' => '2028-10-01', 'fefo' => 'HEALTHY', 'on_hand' => 80, 'allocated' => 20, 'quarantine' => 0],
        ['warehouse' => 'WH-JKT-01', 'zone' => 'BULK_STORAGE', 'bin' => 'Z2-BUL-R02-B02', 'sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'batch' => 'NON-BATCH', 'exp' => '-', 'fefo' => 'NON_EXPIRY', 'on_hand' => 450, 'allocated' => 50, 'quarantine' => 0],
    ];
@endphp

<x-layouts.app title="Inventory Balances &amp; Batch Explorer" activeMenu="balances">
    <x-slot:subtitle>Real-time bin-level stock snapshot (On-Hand, Allocated, Quarantine, and Available Qty).</x-slot:subtitle>

    <div x-data="{ wh: 'ALL', zone: 'ALL', fefo: 'ALL', search: '' }" class="space-y-4">
        <x-filter-bar title="REAL-TIME STOCK BALANCES" :defaultOpen="true">
            <x-slot:filters>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label for="bal-search" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">SKU / Batch</label>
                        <input id="bal-search" type="search" x-model="search" placeholder="SKU or LOT..." class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm focus:border-brand-navy focus:outline-none">
                    </div>
                    <div>
                        <label for="bal-wh" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Warehouse</label>
                        <select id="bal-wh" x-model="wh" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All Warehouses</option>
                            <option value="WH-JKT-01">WH-JKT-01</option>
                            <option value="WH-SBY-01">WH-SBY-01</option>
                        </select>
                    </div>
                    <div>
                        <label for="bal-zone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Zone</label>
                        <select id="bal-zone" x-model="zone" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All Zones</option>
                            <option value="PICK_FACE">Pick Face</option>
                            <option value="BULK_STORAGE">Bulk Storage</option>
                            <option value="QUARANTINE">Quarantine</option>
                        </select>
                    </div>
                    <div>
                        <label for="bal-fefo" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">FEFO Status</label>
                        <select id="bal-fefo" x-model="fefo" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] text-sm bg-white focus:border-brand-navy focus:outline-none">
                            <option value="ALL">All</option>
                            <option value="NEAR_EXPIRY">Near Expiry</option>
                            <option value="HEALTHY">Healthy</option>
                            <option value="NON_EXPIRY">Non-Expiry (FIFO)</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <x-button variant="secondary" @click="wh = 'ALL'; zone = 'ALL'; fefo = 'ALL'; search = ''">Reset</x-button>
                    </div>
                </div>
            </x-slot:filters>
        </x-filter-bar>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">Warehouse / Bin</th>
                    <th class="py-3.5 px-5">SKU / Product</th>
                    <th class="py-3.5 px-5">Batch / Expiry</th>
                    <th class="py-3.5 px-5 text-right">On-Hand</th>
                    <th class="py-3.5 px-5 text-right">Allocated</th>
                    <th class="py-3.5 px-5 text-right">Quarantine</th>
                    <th class="py-3.5 px-5 text-right">Available</th>
                </tr>
            </x-slot:head>

            @foreach ($balances as $row)
                @php
                    $available = max(0, $row['on_hand'] - $row['allocated']);
                @endphp
                <tr x-show="(wh === 'ALL' || wh === '{{ $row['warehouse'] }}') && (zone === 'ALL' || zone === '{{ $row['zone'] }}') && (fefo === 'ALL' || fefo === '{{ $row['fefo'] }}') && (search === '' || '{{ strtolower($row['sku'].' '.$row['name'].' '.$row['batch']) }}'.includes(search.toLowerCase()))">
                    <td class="py-3.5 px-5">
                        <div class="font-mono font-bold text-brand-navy">{{ $row['bin'] }}</div>
                        <div class="text-xs text-slate-600">{{ $row['warehouse'] }} ({{ $row['zone'] }})</div>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-slate-800">{{ $row['name'] }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $row['sku'] }}</div>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="font-mono text-xs font-semibold">{{ $row['batch'] }}</div>
                        <div class="font-mono text-xs {{ $row['fefo'] === 'NEAR_EXPIRY' ? 'font-bold text-rose-700' : 'text-slate-600' }}">
                            Exp: {{ $row['exp'] }}
                        </div>
                    </td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-semibold">{{ number_format($row['on_hand']) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums text-amber-800">{{ number_format($row['allocated']) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums text-orange-700">{{ number_format($row['quarantine']) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-extrabold text-teal-700">{{ number_format($available) }}</td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</x-layouts.app>
