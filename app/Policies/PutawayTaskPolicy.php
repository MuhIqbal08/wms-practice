<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PutawayTask;
use App\Models\User;

class PutawayTaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('putaway.view');
    }

    public function view(User $user, PutawayTask $putawayTask): bool
    {
        return $user->can('putaway.view') && $user->hasWarehouseAccess($putawayTask->warehouse_id);
    }

    public function execute(User $user, PutawayTask $putawayTask): bool
    {
        return $user->can('putaway.execute')
            && $user->hasWarehouseAccess($putawayTask->warehouse_id)
            && $putawayTask->status !== 'COMPLETED';
    }
}
