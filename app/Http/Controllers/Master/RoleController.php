<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateRolePermissionsRequest;
use App\Services\Master\RolePermissionService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        private readonly RolePermissionService $rolePermissionService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Role::class);

        $roles = Role::query()
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $groupedPermissions = Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $p): string => explode('.', $p->name)[0]);

        return view('master.roles.index', [
            'roles' => $roles,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }

    public function update(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        $this->authorize('update', $role);

        $permissions = array_values(array_map('strval', $request->validated('permissions', [])));

        try {
            $this->rolePermissionService->updatePermissions($role->id, $permissions, (int) $request->user()->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('master.roles.index')
            ->with('success', "Permissions for role [{$role->name}] updated and logged.");
    }
}
