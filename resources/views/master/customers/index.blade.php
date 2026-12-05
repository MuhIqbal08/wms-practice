@php
    $customers = [
        ['code' => 'CUS-001', 'name' => 'RSUP Cipto Mangunkusumo', 'contact' => 'Instalasi Farmasi', 'phone' => '021-3193080', 'city' => 'Jakarta Pusat', 'address' => 'Jl. Diponegoro No. 71, Jakarta'],
        ['code' => 'CUS-002', 'name' => 'Apotek Sehat Sentosa', 'contact' => 'apt. Maya Sari', 'phone' => '022-4231100', 'city' => 'Bandung', 'address' => 'Jl. Asia Afrika No. 112, Bandung'],
        ['code' => 'CUS-003', 'name' => 'RSUD Dr. Soetomo', 'contact' => 'Logistik Medis', 'phone' => '031-5501078', 'city' => 'Surabaya', 'address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6, Surabaya'],
    ];
@endphp

<x-layouts.app title="Customers" activeMenu="customers">
    <x-slot:subtitle>Manage outbound delivery destinations and customer shipping profiles.</x-slot:subtitle>

    <x-slot:actions>
        <x-button x-data @click="$dispatch('open-modal', 'add-customer')">+ Add Customer</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Code</th>
                <th class="py-3.5 px-5">Customer Name</th>
                <th class="py-3.5 px-5">Contact</th>
                <th class="py-3.5 px-5">Shipping Address</th>
                <th class="py-3.5 px-5">City</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($customers as $cus)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $cus['code'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $cus['name'] }}</td>
                <td class="py-3.5 px-5">
                    <div>{{ $cus['contact'] }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $cus['phone'] }}</div>
                </td>
                <td class="py-3.5 px-5 text-xs text-slate-600">{{ $cus['address'] }}</td>
                <td class="py-3.5 px-5">{{ $cus['city'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge status="APPROVED" /></td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="add-customer" title="Register New Customer">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="code" label="Customer Code" placeholder="CUS-004" required />
                <x-form-input name="city" label="City" placeholder="Semarang" />
            </div>
            <x-form-input name="name" label="Customer Name" placeholder="RS Karyadi Semarang" required />
            <x-form-input name="shipping_address" label="Shipping Address" placeholder="Jl. Dr. Sutomo No. 16" required />
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'add-customer')">Cancel</x-button>
                <x-button type="submit">Save Customer</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
