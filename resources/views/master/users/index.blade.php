@php
    $users = [
        ['code' => 'EMP-001', 'name' => 'System Super Admin', 'email' => 'superadmin@wms.test', 'role' => \App\Enums\RoleName::SUPER_ADMIN, 'warehouses' => ['WH-JKT-01', 'WH-SBY-01'], 'active' => true],
        ['code' => 'EMP-002', 'name' => 'Budi Santoso', 'email' => 'manager@wms.test', 'role' => \App\Enums\RoleName::WAREHOUSE_MANAGER, 'warehouses' => ['WH-JKT-01', 'WH-SBY-01'], 'active' => true],
        ['code' => 'EMP-003', 'name' => 'Siti Rahma', 'email' => 'ic@wms.test', 'role' => \App\Enums\RoleName::INVENTORY_CONTROLLER, 'warehouses' => ['WH-JKT-01', 'WH-SBY-01'], 'active' => true],
        ['code' => 'EMP-004', 'name' => 'Andi Wijaya', 'email' => 'inbound@wms.test', 'role' => \App\Enums\RoleName::INBOUND_ADMIN, 'warehouses' => ['WH-JKT-01'], 'active' => true],
        ['code' => 'EMP-005', 'name' => 'Dewi Lestari', 'email' => 'outbound@wms.test', 'role' => \App\Enums\RoleName::OUTBOUND_ADMIN, 'warehouses' => ['WH-JKT-01'], 'active' => true],
        ['code' => 'EMP-006', 'name' => 'Rudi Hartono', 'email' => 'qc@wms.test', 'role' => \App\Enums\RoleName::QC_INSPECTOR, 'warehouses' => ['WH-JKT-01'], 'active' => true],
        ['code' => 'EMP-007', 'name' => 'Agus Pratama', 'email' => 'operator@wms.test', 'role' => \App\Enums\RoleName::WAREHOUSE_OPERATOR, 'warehouses' => ['WH-JKT-01'], 'active' => true],
    ];
@endphp

<x-layouts.app title="Users & Warehouse Access" activeMenu="users">
    <x-slot:subtitle>Manage employee accounts, RBAC role assignments, and warehouse scoping.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.roles.index')">View Role Matrix</x-button>
        <x-button x-data @click="$dispatch('open-modal', 'add-user')">+ Add User</x-button>
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Employee Code</th>
                <th class="py-3.5 px-5">Name &amp; Email</th>
                <th class="py-3.5 px-5">Assigned Role</th>
                <th class="py-3.5 px-5">Warehouse Access</th>
                <th class="py-3.5 px-5">Status</th>
            </tr>
        </x-slot:head>

        @foreach ($users as $usr)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $usr['code'] }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $usr['name'] }}</div>
                    <div class="text-xs text-slate-600">{{ $usr['email'] }}</div>
                </td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$usr['role']" />
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($usr['warehouses'] as $wh)
                            <span class="px-2 py-0.5 rounded bg-input-surface text-brand-navy font-mono text-xs font-bold">{{ $wh }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$usr['active'] ? 'APPROVED' : 'REJECTED'" />
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-modal name="add-user" title="Create Employee Account">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="employee_code" label="Employee Code" placeholder="EMP-008" required />
                <x-form-input name="name" label="Full Name" placeholder="Ahmad Fauzi" required />
            </div>
            <x-form-input name="email" type="email" label="Email Address" placeholder="ahmad@wms.test" required />
            <x-form-select
                name="role"
                label="Role"
                :options="collect(\App\Enums\RoleName::cases())->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all()"
                required
            />
            <div class="space-y-1.5">
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-700">Warehouse Access</span>
                <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="warehouses[]" value="1" checked class="w-4 h-4 rounded border-slate-300 text-brand-navy">
                        <span class="font-mono font-semibold">WH-JKT-01</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="warehouses[]" value="2" class="w-4 h-4 rounded border-slate-300 text-brand-navy">
                        <span class="font-mono font-semibold">WH-SBY-01</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'add-user')">Cancel</x-button>
                <x-button type="submit">Create User</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
