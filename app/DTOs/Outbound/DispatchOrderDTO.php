<?php

declare(strict_types=1);

namespace App\DTOs\Outbound;

readonly class DispatchOrderDTO
{
    public function __construct(
        public int $deliveryOrderId,
        public int $dispatcherId,
        public ?string $courierName = null,
        public ?string $trackingNumber = null,
    ) {}
}
