<x-layouts.app title="Customers" activeMenu="customers">
    <x-slot:subtitle>Manage outbound delivery destinations and customer shipping profiles.</x-slot:subtitle>

    <x-slot:actions>
        @can('create', \App\Models\Customer::class)
            <x-button x-data @click="$dispatch('open-modal', 'add-customer')">+ Add Customer</x-button>
        @endcan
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

        @forelse ($customers as $cus)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $cus->code }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $cus->name }}</td>
                <td class="py-3.5 px-5">
                    <div>{{ $cus->contact_person ?? '-' }}</div>
                    <div class="font-mono text-xs text-slate-600">{{ $cus->phone ?? '-' }}</div>
                </td>
                <td class="py-3.5 px-5 text-xs text-slate-600">{{ $cus->shipping_address ?? '-' }}</td>
                <td class="py-3.5 px-5">{{ $cus->city ?? '-' }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$cus->is_active ? 'APPROVED' : 'REJECTED'" /></td>
            </tr>
        @empty
            <tr>
                <td colspan="6"><x-empty-state title="No customers found" description="Register a customer to create outbound sales orders." /></td>
            </tr>
        @endforelse
    </x-data-table>

    @can('create', \App\Models\Customer::class)
        <x-modal name="add-customer" title="Register New Customer">
            <form action="{{ route('master.customers.store') }}" method="POST" class="space-y-4">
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
    @endcan
</x-layouts.app>
