<?php

declare(strict_types=1);

namespace App\DTOs\Inbound;

readonly class ReceiveGoodsDTO
{
    /**
     * @param  list<array{
     *     purchase_order_item_id: int|null,
     *     product_id: int,
     *     received_qty: float,
     *     batch_number: string|null,
     *     manufactured_date: string|null,
     *     expiry_date: string|null,
     * }>  $items
     */
    public function __construct(
        public int $warehouseId,
        public ?int $purchaseOrderId,
        public int $supplierId,
        public int $stagingBinId,
        public ?string $notes,
        public int $actorId,
        public array $items,
    ) {}
}
