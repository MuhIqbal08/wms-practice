<?php

declare(strict_types=1);

namespace App\Enums;

enum RotationMethod: string
{
    case FEFO = 'FEFO';
    case FIFO = 'FIFO';

    public function label(): string
    {
        return match ($this) {
            self::FEFO => 'FEFO (First-Expired, First-Out)',
            self::FIFO => 'FIFO (First-In, First-Out)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FEFO => 'bg-purple-100 text-purple-700',
            self::FIFO => 'bg-blue-100 text-blue-700',
        };
    }
}
