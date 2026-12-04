<?php

declare(strict_types=1);

namespace App\Enums;

enum QcStatus: string
{
    case PASSED = 'PASSED';
    case QUARANTINE = 'QUARANTINE';
    case REJECTED = 'REJECTED';

    public function label(): string
    {
        return match ($this) {
            self::PASSED => 'Passed',
            self::QUARANTINE => 'Quarantine',
            self::REJECTED => 'Rejected',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PASSED => 'bg-emerald-100 text-emerald-700',
            self::QUARANTINE => 'bg-amber-100 text-amber-800',
            self::REJECTED => 'bg-rose-100 text-rose-700',
        };
    }
}
