<?php

declare(strict_types=1);

namespace App\Exceptions;

use BackedEnum;
use DomainException;

class InvalidStateTransitionException extends DomainException
{
    public function __construct(
        string $message = 'The requested document state transition is not allowed.',
        int $code = 422,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function between(
        BackedEnum $from,
        BackedEnum $to,
        ?string $documentNumber = null,
    ): self {
        $doc = $documentNumber !== null ? " on document [{$documentNumber}]" : '';

        return new self(
            sprintf(
                'Invalid state transition%s: cannot transition from [%s] to [%s].',
                $doc,
                (string) $from->value,
                (string) $to->value,
            ),
        );
    }
}
