<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;

class WarehousePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('warehouse.view');
    }

    public function view(User $user, Warehouse $warehouse): bool
    {
        return $user->can('warehouse.view') && $user->hasWarehouseAccess($warehouse->id);
    }

    public function create(User $user): bool
    {
        return $user->can('warehouse.create');
    }

    public function update(User $user, Warehouse $warehouse): bool
    {
        return $user->can('warehouse.update') && $user->hasWarehouseAccess($warehouse->id);
    }

    public function delete(User $user, Warehouse $warehouse): bool
    {
        return $user->can('warehouse.delete') && $user->hasWarehouseAccess($warehouse->id);
    }
}
