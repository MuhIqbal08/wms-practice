<?php

declare(strict_types=1);

namespace App\DTOs\Inventory;

use App\Enums\TransferType;

readonly class CreateTransferDTO
{
    /**
     * @param  list<array{
     *     product_id: int,
     *     batch_id: int|null,
     *     source_bin_id: int,
     *     destination_bin_id: int|null,
     *     qty: float,
     * }>  $items
     */
    public function __construct(
        public int $sourceWarehouseId,
        public int $destinationWarehouseId,
        public TransferType $type,
        public ?string $notes,
        public int $actorId,
        public array $items,
    ) {}
}
