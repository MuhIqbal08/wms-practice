<?php

declare(strict_types=1);

namespace App\Enums;

enum ZoneType: string
{
    case RECEIVING = 'RECEIVING';
    case BULK_STORAGE = 'BULK_STORAGE';
    case PICK_FACE = 'PICK_FACE';
    case QUARANTINE = 'QUARANTINE';
    case DISPATCH = 'DISPATCH';

    public function label(): string
    {
        return match ($this) {
            self::RECEIVING => 'Receiving Dock',
            self::BULK_STORAGE => 'Bulk Storage',
            self::PICK_FACE => 'Pick Face',
            self::QUARANTINE => 'Quarantine',
            self::DISPATCH => 'Staging / Dispatch',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::RECEIVING => 'bg-blue-100 text-blue-700',
            self::BULK_STORAGE => 'bg-slate-100 text-slate-700',
            self::PICK_FACE => 'bg-teal-100 text-teal-700',
            self::QUARANTINE => 'bg-rose-100 text-rose-700',
            self::DISPATCH => 'bg-amber-100 text-amber-800',
        };
    }
}
