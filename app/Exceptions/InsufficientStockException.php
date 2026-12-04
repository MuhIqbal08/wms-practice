<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class InsufficientStockException extends DomainException
{
    public function __construct(
        string $message = 'Insufficient available stock to complete the requested operation.',
        int $code = 422,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function forProduct(
        string $sku,
        float $requestedQty,
        float $availableQty,
        ?string $binCode = null,
    ): self {
        $location = $binCode !== null ? " in bin [{$binCode}]" : '';

        return new self(
            sprintf(
                'Insufficient stock for SKU [%s]%s: requested %.4f, available %.4f.',
                $sku,
                $location,
                $requestedQty,
                $availableQty,
            ),
        );
    }

    public static function allocationExceedsOnHand(
        string $sku,
        float $onHandQty,
        float $allocatedQty,
    ): self {
        return new self(
            sprintf(
                'Adjustment would cause on-hand stock (%.4f) for SKU [%s] to fall below allocated stock (%.4f).',
                $onHandQty,
                $sku,
                $allocatedQty,
            ),
        );
    }
}
