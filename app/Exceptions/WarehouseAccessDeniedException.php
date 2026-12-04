<?php

declare(strict_types=1);

namespace App\Exceptions;

class WarehouseAccessDeniedException extends UnauthorizedWarehouseAccessException
{
    public function __construct(
        string $message = 'Access to the requested warehouse is denied.',
        int $code = 403,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
