<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\InvalidStateTransitionException;

enum OpnameStatus: string
{
    case DRAFT = 'DRAFT';
    case COUNTING = 'COUNTING';
    case REVIEW = 'REVIEW';
    case COMPLETED = 'COMPLETED';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::COUNTING => 'Counting (Frozen)',
            self::REVIEW => 'Under Review',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-slate-100 text-slate-700',
            self::COUNTING => 'bg-amber-100 text-amber-800',
            self::REVIEW => 'bg-blue-100 text-blue-700',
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
            self::DRAFT => [self::COUNTING, self::CANCELLED],
            self::COUNTING => [self::REVIEW, self::CANCELLED],
            self::REVIEW => [self::COMPLETED, self::CANCELLED],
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
