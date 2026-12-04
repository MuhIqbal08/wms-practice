<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\InvalidStateTransitionException;

enum InboundStatus: string
{
    case DRAFT = 'DRAFT';
    case SCHEDULED = 'SCHEDULED';
    case RECEIVING = 'RECEIVING';
    case QC_PENDING = 'QC_PENDING';
    case PUTAWAY_PENDING = 'PUTAWAY_PENDING';
    case COMPLETED = 'COMPLETED';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::SCHEDULED => 'Scheduled (ASN)',
            self::RECEIVING => 'Receiving',
            self::QC_PENDING => 'QC Pending',
            self::PUTAWAY_PENDING => 'Put-away Pending',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-slate-100 text-slate-700',
            self::SCHEDULED => 'bg-blue-100 text-blue-700',
            self::RECEIVING => 'bg-amber-100 text-amber-800',
            self::QC_PENDING => 'bg-purple-100 text-purple-700',
            self::PUTAWAY_PENDING => 'bg-orange-100 text-orange-700',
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
            self::DRAFT => [self::SCHEDULED, self::CANCELLED],
            self::SCHEDULED => [self::RECEIVING, self::CANCELLED],
            self::RECEIVING => [self::QC_PENDING, self::PUTAWAY_PENDING],
            self::QC_PENDING => [self::PUTAWAY_PENDING, self::COMPLETED],
            self::PUTAWAY_PENDING => [self::COMPLETED],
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
