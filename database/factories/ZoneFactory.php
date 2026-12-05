<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ZoneType;
use App\Models\Warehouse;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Zone>
 */
class ZoneFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'code' => 'ZN-'.strtoupper(fake()->unique()->lexify('??##')),
            'name' => fake()->words(2, true).' Zone',
            'type' => fake()->randomElement(ZoneType::cases()),
            'is_active' => true,
        ];
    }
}
