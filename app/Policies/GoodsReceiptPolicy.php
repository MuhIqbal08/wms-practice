<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\InboundStatus;
use App\Models\GoodsReceipt;
use App\Models\User;

class GoodsReceiptPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('inbound.view');
    }

    public function view(User $user, GoodsReceipt $goodsReceipt): bool
    {
        return $user->can('inbound.view') && $user->hasWarehouseAccess($goodsReceipt->warehouse_id);
    }

    public function create(User $user): bool
    {
        return $user->can('inbound.receive') || $user->can('inbound.create');
    }

    public function update(User $user, GoodsReceipt $goodsReceipt): bool
    {
        if (in_array($goodsReceipt->status, [InboundStatus::COMPLETED, InboundStatus::CANCELLED], true)) {
            return false;
        }

        return $user->can('inbound.update') && $user->hasWarehouseAccess($goodsReceipt->warehouse_id);
    }
}
