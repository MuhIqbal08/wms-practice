<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\OutboundStatus;
use App\Models\SalesOrder;
use App\Models\User;

class SalesOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('outbound.view');
    }

    public function view(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('outbound.view') && $user->hasWarehouseAccess($salesOrder->warehouse_id);
    }

    public function create(User $user): bool
    {
        return $user->can('outbound.create');
    }

    public function allocate(User $user, SalesOrder $salesOrder): bool
    {
        return $salesOrder->status === OutboundStatus::DRAFT
            && $user->can('outbound.allocate')
            && $user->hasWarehouseAccess($salesOrder->warehouse_id);
    }

    public function cancel(User $user, SalesOrder $salesOrder): bool
    {
        if (in_array($salesOrder->status, [OutboundStatus::SHIPPED, OutboundStatus::CANCELLED], true)) {
            return false;
        }

        return $user->can('outbound.update') && $user->hasWarehouseAccess($salesOrder->warehouse_id);
    }
}
