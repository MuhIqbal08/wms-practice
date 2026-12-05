<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\AdjustmentStatus;
use App\Models\StockAdjustment;
use App\Models\User;

class StockAdjustmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('adjustment.view');
    }

    public function view(User $user, StockAdjustment $stockAdjustment): bool
    {
        return $user->can('adjustment.view') && $user->hasWarehouseAccess($stockAdjustment->warehouse_id);
    }

    public function create(User $user): bool
    {
        return $user->can('adjustment.create');
    }

    public function approve(User $user, StockAdjustment $stockAdjustment): bool
    {
        if ($stockAdjustment->status !== AdjustmentStatus::PENDING_APPROVAL) {
            return false;
        }

        // Hard Segregation of Duties (SoD): requester cannot approve their own adjustment.
        if ($stockAdjustment->requested_by === $user->id) {
            return false;
        }

        return $user->can('adjustment.approve') && $user->hasWarehouseAccess($stockAdjustment->warehouse_id);
    }

    public function reject(User $user, StockAdjustment $stockAdjustment): bool
    {
        if ($stockAdjustment->status !== AdjustmentStatus::PENDING_APPROVAL) {
            return false;
        }

        if ($stockAdjustment->requested_by === $user->id) {
            return false;
        }

        return $user->can('adjustment.reject') && $user->hasWarehouseAccess($stockAdjustment->warehouse_id);
    }
}
