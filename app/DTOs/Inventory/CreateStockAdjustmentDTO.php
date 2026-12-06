<?php

declare(strict_types=1);

namespace App\DTOs\Inventory;

use App\Enums\AdjustmentReason;

readonly class CreateStockAdjustmentDTO
{
    /**
     * @param  list<array{
     *     bin_id: int,
     *     product_id: int,
     *     batch_id: int|null,
     *     qty_adjustment: float,
     * }>  $items
     */
    public function __construct(
        public int $warehouseId,
        public ?int $stockOpnameId,
        public AdjustmentReason $reasonCode,
        public string $notes,
        public int $requestedBy,
        public array $items,
    ) {}
}
