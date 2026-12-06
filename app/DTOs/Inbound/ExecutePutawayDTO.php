<?php

declare(strict_types=1);

namespace App\DTOs\Inbound;

readonly class ExecutePutawayDTO
{
    public function __construct(
        public int $putawayTaskId,
        public int $destinationBinId,
        public float $qty,
        public int $actorId,
    ) {}
}
