<?php

declare(strict_types=1);

namespace App\Enums;

enum MovementType: string
{
    case INBOUND_RECEIVE = 'INBOUND_RECEIVE';
    case PUTAWAY_IN = 'PUTAWAY_IN';
    case PUTAWAY_OUT = 'PUTAWAY_OUT';
    case OUTBOUND_SHIP = 'OUTBOUND_SHIP';
    case TRANSFER_OUT = 'TRANSFER_OUT';
    case TRANSFER_IN = 'TRANSFER_IN';
    case ADJUSTMENT_PLUS = 'ADJUSTMENT_PLUS';
    case ADJUSTMENT_MINUS = 'ADJUSTMENT_MINUS';
    case QC_QUARANTINE = 'QC_QUARANTINE';
    case QC_RELEASE = 'QC_RELEASE';
    case QC_REJECT = 'QC_REJECT';

    public function label(): string
    {
        return match ($this) {
            self::INBOUND_RECEIVE => 'Inbound Receive',
            self::PUTAWAY_IN => 'Put-away In',
            self::PUTAWAY_OUT => 'Put-away Out',
            self::OUTBOUND_SHIP => 'Outbound Ship',
            self::TRANSFER_OUT => 'Transfer Out',
            self::TRANSFER_IN => 'Transfer In',
            self::ADJUSTMENT_PLUS => 'Adjustment (+)',
            self::ADJUSTMENT_MINUS => 'Adjustment (-)',
            self::QC_QUARANTINE => 'QC Quarantine',
            self::QC_RELEASE => 'QC Release',
            self::QC_REJECT => 'QC Reject',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::INBOUND_RECEIVE, self::PUTAWAY_IN, self::TRANSFER_IN, self::ADJUSTMENT_PLUS, self::QC_RELEASE => 'bg-emerald-100 text-emerald-700',
            self::PUTAWAY_OUT, self::TRANSFER_OUT => 'bg-blue-100 text-blue-700',
            self::OUTBOUND_SHIP, self::ADJUSTMENT_MINUS => 'bg-orange-100 text-orange-700',
            self::QC_QUARANTINE => 'bg-amber-100 text-amber-800',
            self::QC_REJECT => 'bg-rose-100 text-rose-700',
        };
    }

    public function isInbound(): bool
    {
        return match ($this) {
            self::INBOUND_RECEIVE,
            self::PUTAWAY_IN,
            self::TRANSFER_IN,
            self::ADJUSTMENT_PLUS,
            self::QC_RELEASE => true,
            default => false,
        };
    }
}
