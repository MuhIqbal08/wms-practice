<?php

declare(strict_types=1);

namespace App\Exceptions;

use DomainException;

class QuarantineStockException extends DomainException
{
    public function __construct(
        string $message = 'Operation is not allowed on quarantined stock.',
        int $code = 422,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function cannotAllocate(string $sku, float $quarantineQty): self
    {
        return new self(
            sprintf(
                'Cannot allocate or pick SKU [%s]: %.4f units are currently held in quarantine pending QC.',
                $sku,
                $quarantineQty,
            ),
        );
    }

    public static function insufficientQuarantine(
        string $sku,
        float $requestedQty,
        float $quarantineQty,
    ): self {
        return new self(
            sprintf(
                'Insufficient quarantine stock for SKU [%s]: requested %.4f, in quarantine %.4f.',
                $sku,
                $requestedQty,
                $quarantineQty,
            ),
        );
    }
}
