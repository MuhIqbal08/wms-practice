<?php

declare(strict_types=1);

namespace App\DTOs\Inventory;

use App\Enums\MovementType;

readonly class StockMutationDTO
{
    public function __construct(
        public int $warehouseId,
        public int $binId,
        public int $productId,
        public ?int $batchId,
        public MovementType $movementType,
        public float $qtyChange,
        public string $referenceType,
        public int $referenceId,
        public int $actorId,
        public ?string $notes = null,
    ) {}
}
