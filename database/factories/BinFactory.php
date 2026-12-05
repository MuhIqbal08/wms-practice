<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Bin;
use App\Models\Rack;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bin>
 */
class BinFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'rack_id' => Rack::factory(),
            'code' => 'BIN-'.strtoupper(fake()->unique()->bothify('?##-?##')),
            'pick_sequence' => fake()->numberBetween(1, 500),
            'max_weight_kg' => fake()->randomFloat(2, 100, 1500),
            'max_volume_m3' => fake()->randomFloat(4, 1, 10),
            'is_frozen' => false,
            'is_active' => true,
        ];
    }
}
