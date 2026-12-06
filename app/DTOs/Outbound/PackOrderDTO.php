<?php

declare(strict_types=1);

namespace App\DTOs\Outbound;

readonly class PackOrderDTO
{
    public function __construct(
        public int $salesOrderId,
        public int $packerId,
        public ?string $courierName = null,
        public ?string $trackingNumber = null,
        public ?string $notes = null,
    ) {}
}
