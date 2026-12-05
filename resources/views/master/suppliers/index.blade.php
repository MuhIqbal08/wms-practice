@php
    $suppliers = [
        ['code' => 'SUP-001', 'name' => 'PT Kimia Farma Trading', 'contact' => 'Hendra Kusuma', 'phone' => '021-5550192', 'email' => 'supply@kftd.co.id', 'city' => 'Jakarta'],
        ['code' => 'SUP-002', 'name' => 'PT Kalbe Enseval Putra', 'contact' => 'Rina Permata', 'phone' => '021-8890234', 'email' => 'orders@enseval.co.id', 'city' => 'Bekasi'],
        ['code' => 'SUP-003', 'name' => 'PT Indo Packaging Utama', 'contact' => 'Dedi Kurniawan', 'phone' => '021-5439981', 'email' => 'sales@indopack.co.id', 'city' => 'Tangerang'],
    ];
@endphp

<x-layouts.app title="Suppliers" activeMenu="suppliers">
    <x-slot:subtitle>Manage vendor master data for inbound purchase orders and receiving.</x-slot:subtitle>

    <x-slot:actions>
        <x-button x-data @click="$dispatch('open-modal', 'add-supplier')">+ Add Supplier</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Code</th>
                <th class="py-3.5 px-5">Supplier Name</th>
                <th class="py-3.5 px-5">Contact Person</th>
                <th class="py-3.5 px-5">Phone / Email</th>
                <th class="py-3.5 px-5">City</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($suppliers as $sup)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $sup['code'] }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $sup['name'] }}</td>
                <td class="py-3.5 px-5">{{ $sup['contact'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-mono text-xs">{{ $sup['phone'] }}</div>
                    <div class="text-xs text-slate-600">{{ $sup['email'] }}</div>
                </td>
                <td class="py-3.5 px-5">{{ $sup['city'] }}</td>
                <td class="py-3.5 px-5"><x-status-badge status="APPROVED" /></td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="add-supplier" title="Register New Supplier">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="code" label="Supplier Code" placeholder="SUP-004" required />
                <x-form-input name="city" label="City" placeholder="Surabaya" />
            </div>
            <x-form-input name="name" label="Company Name" placeholder="PT Phapros Tbk" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="contact_person" label="Contact Person" placeholder="Bapak Andi" />
                <x-form-input name="phone" label="Phone" placeholder="021-5551234" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'add-supplier')">Cancel</x-button>
                <x-button type="submit">Save Supplier</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
