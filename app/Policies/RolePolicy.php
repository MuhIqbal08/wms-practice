<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('user.view');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->hasRole(RoleName::SUPER_ADMIN->value) && $user->can('user.update');
    }
}
