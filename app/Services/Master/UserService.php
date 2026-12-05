<?php

declare(strict_types=1);

namespace App\Services\Master;

use App\DTOs\Master\CreateUserDTO;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(CreateUserDTO $dto): User
    {
        return DB::transaction(function () use ($dto): User {
            $user = User::query()->create([
                'employee_code' => $dto->employeeCode,
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => Hash::make($dto->password),
                'is_active' => $dto->isActive,
                'email_verified_at' => now(),
            ]);

            $user->syncRoles([$dto->role->value]);

            $syncPayload = [];
            foreach ($dto->warehouseIds as $index => $warehouseId) {
                $syncPayload[$warehouseId] = ['is_default' => $index === 0];
            }
            $user->warehouses()->sync($syncPayload);

            return $user;
        });
    }
}
