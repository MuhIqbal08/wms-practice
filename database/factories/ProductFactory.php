<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\RotationMethod;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => 'SKU-'.strtoupper(fake()->unique()->bothify('???-####')),
            'barcode' => fake()->unique()->ean13(),
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Pharmaceuticals', 'Consumables', 'Electronics', 'Packaging']),
            'base_uom' => 'PCS',
            'rotation_method' => fake()->randomElement(RotationMethod::cases()),
            'requires_batch' => true,
            'requires_expiry' => true,
            'requires_serial' => false,
            'requires_qc' => false,
            'shelf_life_days' => 365,
            'min_stock_alert' => 50.0000,
            'unit_cost' => fake()->randomFloat(2, 5000, 250000),
            'is_active' => true,
        ];
    }
}
