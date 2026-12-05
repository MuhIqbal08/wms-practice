<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DeliveryOrder;
use App\Models\User;

class DeliveryOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('outbound.view');
    }

    public function view(User $user, DeliveryOrder $deliveryOrder): bool
    {
        return $user->can('outbound.view') && $user->hasWarehouseAccess($deliveryOrder->warehouse_id);
    }

    public function dispatch(User $user, DeliveryOrder $deliveryOrder): bool
    {
        return ($user->can('outbound.dispatch') || $user->can('outbound.dispatch.approve'))
            && $user->hasWarehouseAccess($deliveryOrder->warehouse_id)
            && $deliveryOrder->status !== 'SHIPPED';
    }
}
