<?php

declare(strict_types=1);

namespace App\Services\Master;

use App\Enums\RoleName;
use DomainException;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionService
{
    /**
     * @param  list<string>  $permissionNames
     */
    public function updatePermissions(int $roleId, array $permissionNames, int $actorId): Role
    {
        return DB::transaction(function () use ($roleId, $permissionNames, $actorId): Role {
            $role = Role::query()->with('permissions')->findOrFail($roleId);

            if ($role->name === RoleName::SUPER_ADMIN->value) {
                $requiredCore = ['user.view', 'user.update'];
                foreach ($requiredCore as $corePerm) {
                    if (! in_array($corePerm, $permissionNames, true)) {
                        throw new DomainException(
                            "Anti-lockout protection: [{$corePerm}] cannot be removed from SUPER_ADMIN.",
                        );
                    }
                }
            }

            $before = $role->permissions->pluck('name')->sort()->values()->all();

            $role->syncPermissions($permissionNames);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $role->load('permissions');
            $after = $role->permissions->pluck('name')->sort()->values()->all();

            activity()
                ->performedOn($role)
                ->causedBy($actorId)
                ->withProperties([
                    'role' => $role->name,
                    'before' => $before,
                    'after' => $after,
                ])
                ->log("Updated permissions for role {$role->name}");

            return $role;
        });
    }
}
