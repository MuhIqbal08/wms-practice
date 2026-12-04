<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class BinFrozenException extends DomainException
{
    public function __construct(
        string $message = 'The target bin is currently frozen for stock opname and cannot be modified.',
        int $code = 423,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function forBin(string $binCode): self
    {
        return new self(
            sprintf(
                'Bin [%s] is currently frozen for active stock opname; stock movements in or out are blocked.',
                $binCode,
            ),
        );
    }
}
