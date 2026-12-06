<?php

declare(strict_types=1);

namespace App\DTOs\Inbound;

readonly class CreatePurchaseOrderDTO
{
    /**
     * @param  list<array{product_id: int, ordered_qty: float, unit_cost: float}>  $items
     */
    public function __construct(
        public int $warehouseId,
        public int $supplierId,
        public ?string $expectedDate,
        public ?string $notes,
        public int $createdBy,
        public array $items,
    ) {}
}
