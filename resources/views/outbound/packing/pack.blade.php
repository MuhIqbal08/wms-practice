@php
    $items = [
        ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'picked' => 100, 'packed' => 100],
        ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'picked' => 50, 'packed' => 50],
        ['sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'picked' => 20, 'packed' => 20],
    ];
@endphp

<x-layouts.app title="Pack Order: SO-202612-0010" activeMenu="outbound-packing">
    <x-slot:subtitle>Customer: RSUP Cipto Mangunkusumo | Verify quantities and create shipping packages.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('outbound.packing.index')">Back to Packing Queue</x-button>
    </x-slot:actions>

    <form
        action="{{ route('outbound.shipping.index') }}"
        method="GET"
        x-data="{ packages: [{ number: 'PKG-202612-0001', weight: '12.50', dimensions: '40x30x30 cm' }] }"
        class="space-y-6"
    >
        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="py-3.5 px-5">SKU / Product</th>
                    <th class="py-3.5 px-5 text-right">Picked Qty</th>
                    <th class="py-3.5 px-5 text-right">Verified Packed Qty</th>
                    <th class="py-3.5 px-5">Verification</th>
                </tr>
            </x-slot:head>

            @foreach ($items as $item)
                <tr>
                    <td class="py-3.5 px-5">
                        <div class="font-bold text-brand-navy">{{ $item['name'] }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $item['sku'] }}</div>
                    </td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-semibold">{{ number_format($item['picked']) }}</td>
                    <td class="py-3.5 px-5 text-right tabular-nums font-bold text-teal-700">{{ number_format($item['packed']) }}</td>
                    <td class="py-3.5 px-5"><x-status-badge status="PASSED" /></td>
                </tr>
            @endforeach
        </x-data-table>

        <div class="bg-white rounded-2xl border border-border-subtle p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-brand-navy">Shipping Packages (Koli)</h2>
                <x-button variant="secondary" @click="packages.push({ number: 'PKG-202612-000' + (packages.length + 1), weight: '5.00', dimensions: '30x20x20 cm' })">
                    + Add Package
                </x-button>
            </div>

            <div class="space-y-3">
                <template x-for="(pkg, index) in packages" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-3 rounded-xl bg-canvas-bg border border-border-subtle">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Package #</label>
                            <input type="text" x-model="pkg.number" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Weight (kg)</label>
                            <input type="number" step="0.01" x-model="pkg.weight" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Dimensions (LxWxH)</label>
                            <input type="text" x-model="pkg.dimensions" class="w-full min-h-10 px-3 py-2 rounded-lg border border-[#DCE0EC] bg-white text-sm">
                        </div>
                        <div class="flex justify-end">
                            <x-button variant="danger" @click="packages.splice(index, 1)" x-show="packages.length > 1">Remove</x-button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('outbound.packing.index')">Cancel</x-button>
            <x-button type="submit">Complete Packing &amp; Mark Packed</x-button>
        </div>
    </form>
</x-layouts.app>
