<?php

declare(strict_types=1);

namespace App\DTOs\Master;

use App\Enums\RoleName;

readonly class CreateUserDTO
{
    /**
     * @param  list<int>  $warehouseIds
     */
    public function __construct(
        public string $employeeCode,
        public string $name,
        public string $email,
        public string $password,
        public RoleName $role,
        public array $warehouseIds,
        public bool $isActive = true,
    ) {}
}
