<?php

declare(strict_types=1);

namespace App\DTOs\Inventory;

readonly class CreateOpnameDTO
{
    public function __construct(
        public int $warehouseId,
        public ?int $zoneId,
        public string $scheduledDate,
        public int $createdBy,
    ) {}
}
