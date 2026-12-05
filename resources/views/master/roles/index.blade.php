@php
    $roles = \App\Enums\RoleName::cases();
@endphp

<x-layouts.app title="Roles & Permissions Matrix" activeMenu="roles">
    <x-slot:subtitle>RBAC roles and Segregation of Duties (SoD) permission overview.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.users.index')">Back to Users</x-button>
    </x-slot:actions>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($roles as $role)
            <div class="bg-white rounded-2xl border border-border-subtle p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-3 border-b border-border-subtle pb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-brand-navy">{{ $role->label() }}</h2>
                        <div class="font-mono text-xs text-slate-600 mt-0.5">{{ $role->value }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-input-surface text-brand-navy text-xs font-bold tabular-nums">
                        {{ count($role->defaultPermissions()) }} Permissions
                    </span>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach ($role->defaultPermissions() as $perm)
                        <span class="px-2 py-1 rounded-md bg-canvas-bg border border-border-subtle font-mono text-[11px] font-medium text-slate-700">
                            {{ $perm }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
