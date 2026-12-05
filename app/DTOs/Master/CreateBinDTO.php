<?php

declare(strict_types=1);

namespace App\DTOs\Master;

readonly class CreateBinDTO
{
    public function __construct(
        public int $warehouseId,
        public int $rackId,
        public string $code,
        public int $pickSequence = 0,
        public ?float $maxWeightKg = null,
        public ?float $maxVolumeM3 = null,
        public bool $isActive = true,
    ) {}
}
