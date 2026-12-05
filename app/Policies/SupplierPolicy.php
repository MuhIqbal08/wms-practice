<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('product.view') || $user->can('inbound.view');
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('product.create') || $user->can('warehouse.create');
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->can('product.update') || $user->can('warehouse.update');
    }
}
