<x-layouts.app title="Roles &amp; Permissions Matrix" activeMenu="roles">
    <x-slot:subtitle>Manage RBAC role permissions. Only Super Admin may modify role checkboxes.</x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.users.index')">Back to Users</x-button>
    </x-slot:actions>

    <div class="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl px-4 py-3 text-xs font-semibold">
        Governance &amp; SoD Notice: All permission changes are recorded in <span class="font-mono font-bold">activity_log</span>. Segregation of Duties (SoD) remains strictly enforced at the Policy &amp; Service layers.
    </div>

    <div class="space-y-6">
        @foreach ($roles as $role)
            @php
                $roleEnum = \App\Enums\RoleName::tryFrom($role->name);
                $assigned = $role->permissions->pluck('name')->all();
                $canEdit = auth()->user()?->can('update', $role) ?? false;
            @endphp

            <section x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="bg-white rounded-2xl border border-border-subtle shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-table-header/60 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-brand-navy">{{ $roleEnum?->label() ?? $role->name }}</h2>
                            <div class="font-mono text-xs text-slate-600">{{ $role->name }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white text-brand-navy border border-border-subtle text-xs font-bold tabular-nums">
                            {{ count($assigned) }} / {{ $groupedPermissions->flatten()->count() }} Permissions
                        </span>
                    </div>

                    <button
                        type="button"
                        @click="open = !open"
                        class="min-h-9 px-3.5 py-1.5 rounded-lg bg-white border border-border-subtle text-xs font-bold text-brand-navy hover:bg-slate-50"
                    >
                        <span x-text="open ? 'Hide Matrix' : 'Manage Permissions'">Manage Permissions</span>
                    </button>
                </div>

                <div x-show="open" x-cloak class="p-6">
                    @if ($canEdit)
                        <form action="{{ route('master.roles.permissions.update', $role) }}" method="POST" class="space-y-5">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($groupedPermissions as $module => $perms)
                                    <div class="rounded-xl border border-border-subtle bg-canvas-bg/50 p-4 space-y-2.5">
                                        <div class="text-xs font-extrabold uppercase tracking-wider text-brand-navy border-b border-border-subtle pb-1.5">
                                            {{ $module }}
                                        </div>
                                        <div class="space-y-2">
                                            @foreach ($perms as $perm)
                                                <label class="flex items-center gap-2.5 text-xs text-slate-700 cursor-pointer">
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[]"
                                                        value="{{ $perm->name }}"
                                                        @checked(in_array($perm->name, $assigned, true))
                                                        class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-navy"
                                                    >
                                                    <span class="font-mono font-medium">{{ $perm->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-end pt-2 border-t border-border-subtle">
                                <x-button type="submit">Save {{ $role->name }} Permissions</x-button>
                            </div>
                        </form>
                    @else
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($assigned as $permName)
                                <span class="px-2 py-1 rounded-md bg-canvas-bg border border-border-subtle font-mono text-[11px] font-medium text-slate-700">
                                    {{ $permName }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.app>
