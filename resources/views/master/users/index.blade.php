<x-layouts.app title="Users &amp; Warehouse Access" activeMenu="users">
    <x-slot:subtitle>Manage employee accounts, RBAC role assignments, and warehouse scoping.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.roles.index')">View Role Matrix</x-button>
        @can('user.create')
            <x-button x-data @click="$dispatch('open-modal', 'add-user')">+ Add User</x-button>
        @endcan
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

        @forelse ($users as $usr)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $usr->employee_code ?? '-' }}</td>
                <td class="py-3.5 px-5">
                    <div class="font-bold text-slate-800">{{ $usr->name }}</div>
                    <div class="text-xs text-slate-600">{{ $usr->email }}</div>
                </td>
                <td class="py-3.5 px-5">
                    @foreach ($usr->roles as $role)
                        @php
                            $roleEnum = \App\Enums\RoleName::tryFrom($role->name);
                        @endphp
                        <x-status-badge :status="$roleEnum ?? $role->name" />
                    @endforeach
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($usr->warehouses as $wh)
                            <span class="px-2 py-0.5 rounded bg-input-surface text-brand-navy font-mono text-xs font-bold">{{ $wh->code }}</span>
                        @endforeach
                    </div>
                </td>
                <td class="py-3.5 px-5">
                    <x-status-badge :status="$usr->is_active ? 'APPROVED' : 'REJECTED'" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5"><x-empty-state title="No users found" description="Create an employee account to assign roles and warehouse access." /></td>
            </tr>
        @endforelse
    </x-data-table>

    @can('user.create')
        <x-modal name="add-user" title="Create Employee Account">
            <form action="{{ route('master.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="employee_code" label="Employee Code" placeholder="EMP-008" required />
                    <x-form-input name="name" label="Full Name" placeholder="Ahmad Fauzi" required />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="email" type="email" label="Email Address" placeholder="ahmad@wms.test" required />
                    <x-form-input name="password" type="password" label="Initial Password" placeholder="Min. 8 chars" />
                </div>
                <x-form-select
                    name="role"
                    label="Role"
                    :options="collect(\App\Enums\RoleName::cases())->mapWithKeys(fn ($r) => [$r->value => $r->label()])->all()"
                    required
                />
                <div class="space-y-1.5">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-700">Warehouse Access</span>
                    <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                        @foreach ($warehouses as $wh)
                            <label class="inline-flex items-center gap-2">
                                <input type="checkbox" name="warehouses[]" value="{{ $wh->id }}" class="w-4 h-4 rounded border-slate-300 text-brand-navy">
                                <span class="font-mono font-semibold">{{ $wh->code }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="$dispatch('close-modal', 'add-user')">Cancel</x-button>
                    <x-button type="submit">Create User</x-button>
                </div>
            </form>
        </x-modal>
    @endcan
</x-layouts.app>
