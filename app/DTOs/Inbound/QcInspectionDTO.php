<?php

declare(strict_types=1);

namespace App\DTOs\Inbound;

readonly class QcInspectionDTO
{
    public function __construct(
        public int $qcInspectionId,
        public float $passedQty,
        public float $quarantineQty,
        public float $rejectedQty,
        public ?string $failureReason,
        public int $inspectorId,
    ) {}
}
