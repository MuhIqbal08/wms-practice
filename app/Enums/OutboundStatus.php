<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\InvalidStateTransitionException;

enum OutboundStatus: string
{
    case DRAFT = 'DRAFT';
    case ALLOCATED = 'ALLOCATED';
    case PICKING = 'PICKING';
    case PICKED = 'PICKED';
    case PACKING = 'PACKING';
    case PACKED = 'PACKED';
    case SHIPPED = 'SHIPPED';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::ALLOCATED => 'Allocated',
            self::PICKING => 'Picking',
            self::PICKED => 'Picked',
            self::PACKING => 'Packing',
            self::PACKED => 'Packed',
            self::SHIPPED => 'Shipped',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-slate-100 text-slate-700',
            self::ALLOCATED => 'bg-blue-100 text-blue-700',
            self::PICKING => 'bg-amber-100 text-amber-800',
            self::PICKED => 'bg-teal-100 text-teal-700',
            self::PACKING => 'bg-purple-100 text-purple-700',
            self::PACKED => 'bg-orange-100 text-orange-700',
            self::SHIPPED => 'bg-emerald-100 text-emerald-700',
            self::CANCELLED => 'bg-rose-100 text-rose-700',
        };
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::DRAFT => [self::ALLOCATED, self::CANCELLED],
            self::ALLOCATED => [self::PICKING, self::CANCELLED],
            self::PICKING => [self::PICKED, self::CANCELLED],
            self::PICKED => [self::PACKING],
            self::PACKING => [self::PACKED],
            self::PACKED => [self::SHIPPED],
            self::SHIPPED, self::CANCELLED => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function transitionTo(self $next, ?string $documentNumber = null): self
    {
        if (! $this->canTransitionTo($next)) {
            throw InvalidStateTransitionException::between($this, $next, $documentNumber);
        }

        return $next;
    }
}
