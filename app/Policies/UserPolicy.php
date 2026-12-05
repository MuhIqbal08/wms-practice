<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('user.view');
    }

    public function view(User $user, User $target): bool
    {
        return $user->can('user.view') || $user->id === $target->id;
    }

    public function create(User $user): bool
    {
        return $user->can('user.create');
    }

    public function update(User $user, User $target): bool
    {
        return $user->can('user.update');
    }

    public function delete(User $user, User $target): bool
    {
        return $user->can('user.delete') && $user->id !== $target->id;
    }
}
