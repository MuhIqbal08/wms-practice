<?php

declare(strict_types=1);

namespace App\Enums;

enum TransferType: string
{
    case BIN_TO_BIN = 'BIN_TO_BIN';
    case INTER_WAREHOUSE = 'INTER_WAREHOUSE';

    public function label(): string
    {
        return match ($this) {
            self::BIN_TO_BIN => 'Bin-to-Bin Transfer',
            self::INTER_WAREHOUSE => 'Inter-Warehouse Transfer',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BIN_TO_BIN => 'bg-blue-100 text-blue-700',
            self::INTER_WAREHOUSE => 'bg-purple-100 text-purple-700',
        };
    }
}
