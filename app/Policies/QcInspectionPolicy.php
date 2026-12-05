<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\QcInspection;
use App\Models\User;

class QcInspectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('qc.view');
    }

    public function view(User $user, QcInspection $qcInspection): bool
    {
        return $user->can('qc.view') && $user->hasWarehouseAccess($qcInspection->warehouse_id);
    }

    public function execute(User $user, QcInspection $qcInspection): bool
    {
        return $user->can('qc.execute') && $user->hasWarehouseAccess($qcInspection->warehouse_id);
    }
}
