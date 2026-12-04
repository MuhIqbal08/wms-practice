<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\InvalidStateTransitionException;

enum PickListStatus: string
{
    case PENDING = 'PENDING';
    case IN_PROGRESS = 'IN_PROGRESS';
    case COMPLETED = 'COMPLETED';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'bg-slate-100 text-slate-700',
            self::IN_PROGRESS => 'bg-amber-100 text-amber-800',
            self::COMPLETED => 'bg-emerald-100 text-emerald-700',
            self::CANCELLED => 'bg-rose-100 text-rose-700',
        };
    }

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDING => [self::IN_PROGRESS, self::CANCELLED],
            self::IN_PROGRESS => [self::COMPLETED, self::CANCELLED],
            self::COMPLETED, self::CANCELLED => [],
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
