<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductBatch>
 */
class ProductBatchFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $manufacturedAt = now()->subMonths(fake()->numberBetween(1, 6));

        return [
            'product_id' => Product::factory(),
            'batch_number' => 'LOT-'.now()->format('Ym').'-'.strtoupper(fake()->unique()->bothify('??###')),
            'manufactured_date' => $manufacturedAt->toDateString(),
            'expiry_date' => $manufacturedAt->copy()->addMonths(18)->toDateString(),
        ];
    }
}
