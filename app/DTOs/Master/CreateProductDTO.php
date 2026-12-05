<?php

declare(strict_types=1);

namespace App\DTOs\Master;

use App\Enums\RotationMethod;

readonly class CreateProductDTO
{
    /**
     * @param  list<array{uom_name: string, conversion_factor: float, barcode?: string|null}>  $uoms
     */
    public function __construct(
        public string $sku,
        public ?string $barcode,
        public string $name,
        public ?string $category,
        public string $baseUom,
        public RotationMethod $rotationMethod,
        public bool $requiresBatch = false,
        public bool $requiresExpiry = false,
        public bool $requiresSerial = false,
        public bool $requiresQc = false,
        public ?int $shelfLifeDays = null,
        public float $minStockAlert = 0.0,
        public float $unitCost = 0.0,
        public array $uoms = [],
    ) {}
}
