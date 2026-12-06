<?php

declare(strict_types=1);

namespace App\DTOs\Outbound;

readonly class ConfirmPickItemDTO
{
    public function __construct(
        public int $pickListItemId,
        public float $qtyPicked,
        public int $operatorId,
    ) {}
}
