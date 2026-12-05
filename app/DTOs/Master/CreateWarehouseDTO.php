<?php

declare(strict_types=1);

namespace App\DTOs\Master;

readonly class CreateWarehouseDTO
{
    public function __construct(
        public string $code,
        public string $name,
        public ?string $address,
        public ?string $city,
        public bool $isActive = true,
    ) {}
}
