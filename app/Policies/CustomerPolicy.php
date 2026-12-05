<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('product.view') || $user->can('outbound.view');
    }

    public function view(User $user, Customer $customer): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('product.create') || $user->can('warehouse.create');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->can('product.update') || $user->can('warehouse.update');
    }
}
