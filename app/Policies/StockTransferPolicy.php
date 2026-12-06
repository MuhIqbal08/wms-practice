<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StockTransfer;
use App\Models\User;

class StockTransferPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('transfer.view');
    }

    public function view(User $user, StockTransfer $stockTransfer): bool
    {
        return $user->can('transfer.view')
            && ($user->hasWarehouseAccess($stockTransfer->source_warehouse_id)
                || $user->hasWarehouseAccess($stockTransfer->destination_warehouse_id));
    }

    public function create(User $user): bool
    {
        return $user->can('transfer.create') || $user->can('transfer.execute');
    }

    public function receive(User $user, StockTransfer $stockTransfer): bool
    {
        return ($user->can('transfer.approve') || $user->can('transfer.execute') || $user->can('transfer.create'))
            && $user->hasWarehouseAccess($stockTransfer->destination_warehouse_id);
    }
}
