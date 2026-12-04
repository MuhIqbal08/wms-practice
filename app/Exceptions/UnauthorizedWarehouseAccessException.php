<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class UnauthorizedWarehouseAccessException extends DomainException
{
    public function __construct(
        string $message = 'You are not authorized to access or operate within this warehouse.',
        int $code = 403,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function forWarehouse(int $userId, int $warehouseId, ?string $warehouseCode = null): self
    {
        $label = $warehouseCode !== null ? "{$warehouseCode} (ID: {$warehouseId})" : "ID: {$warehouseId}";

        return new self(
            sprintf(
                'User [%d] is not assigned to warehouse [%s] and cannot perform operations in it.',
                $userId,
                $label,
            ),
        );
    }
}
