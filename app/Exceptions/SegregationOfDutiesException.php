<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class SegregationOfDutiesException extends DomainException
{
    public function __construct(
        string $message = 'Segregation of Duties violation: the requester cannot approve or verify their own transaction.',
        int $code = 403,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function sameActor(string $documentNumber, int $actorId): self
    {
        return new self(
            sprintf(
                'Segregation of Duties violation on [%s]: user [%d] cannot approve a document they created or counted.',
                $documentNumber,
                $actorId,
            ),
        );
    }
}
