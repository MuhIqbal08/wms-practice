<?php

declare(strict_types=1);

namespace App\DTOs\Master;

readonly class CreateCustomerDTO
{
    public function __construct(
        public string $code,
        public string $name,
        public ?string $contactPerson,
        public ?string $phone,
        public ?string $email,
        public ?string $shippingAddress,
        public ?string $city,
    ) {}
}
