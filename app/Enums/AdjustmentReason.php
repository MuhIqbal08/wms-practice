<?php

declare(strict_types=1);

namespace App\Enums;

enum AdjustmentReason: string
{
    case OPNAME_VARIANCE = 'OPNAME_VARIANCE';
    case DAMAGED = 'DAMAGED';
    case EXPIRED = 'EXPIRED';
    case LOST = 'LOST';
    case FOUND = 'FOUND';

    public function label(): string
    {
        return match ($this) {
            self::OPNAME_VARIANCE => 'Stock Opname Variance',
            self::DAMAGED => 'Damaged Goods',
            self::EXPIRED => 'Expired Goods',
            self::LOST => 'Lost / Shrinkage',
            self::FOUND => 'Found / Surplus',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OPNAME_VARIANCE => 'bg-blue-100 text-blue-700',
            self::DAMAGED => 'bg-orange-100 text-orange-700',
            self::EXPIRED => 'bg-rose-100 text-rose-700',
            self::LOST => 'bg-rose-100 text-rose-700',
            self::FOUND => 'bg-emerald-100 text-emerald-700',
        };
    }
}
