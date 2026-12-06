<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StockOpname;
use App\Models\User;

class StockOpnamePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('opname.view');
    }

    public function view(User $user, StockOpname $stockOpname): bool
    {
        return $user->can('opname.view') && $user->hasWarehouseAccess($stockOpname->warehouse_id);
    }

    public function create(User $user): bool
    {
        return $user->can('opname.create');
    }

    public function count(User $user, StockOpname $stockOpname): bool
    {
        return ($user->can('opname.count') || $user->can('opname.create'))
            && $user->hasWarehouseAccess($stockOpname->warehouse_id);
    }

    public function review(User $user, StockOpname $stockOpname): bool
    {
        return ($user->can('opname.review') || $user->can('opname.approve'))
            && $user->hasWarehouseAccess($stockOpname->warehouse_id);
    }
}
