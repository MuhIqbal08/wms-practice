<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

class DocumentNumberGenerator
{
    public static function generate(string $prefix): string
    {
        $datePart = now()->format('Ym');
        $randomPart = strtoupper(Str::random(6));

        return sprintf('%s-%s-%s', strtoupper($prefix), $datePart, $randomPart);
    }
}
