<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('inbound.view');
    }

    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('inbound.view') && $user->hasWarehouseAccess($purchaseOrder->warehouse_id);
    }

    public function create(User $user): bool
    {
        return $user->can('inbound.create');
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('inbound.update') && $user->hasWarehouseAccess($purchaseOrder->warehouse_id);
    }
}
