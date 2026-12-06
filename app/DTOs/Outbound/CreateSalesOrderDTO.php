<?php

declare(strict_types=1);

namespace App\DTOs\Outbound;

readonly class CreateSalesOrderDTO
{
    /**
     * @param  list<array{product_id: int, requested_qty: float}>  $items
     */
    public function __construct(
        public int $warehouseId,
        public ?int $customerId,
        public string $customerName,
        public string $shippingAddress,
        public string $requestedShipDate,
        public ?string $notes,
        public int $createdBy,
        public array $items,
    ) {}
}
