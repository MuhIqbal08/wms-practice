<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Rack;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rack>
 */
class RackFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'zone_id' => Zone::factory(),
            'code' => 'R-'.fake()->unique()->numerify('###'),
            'aisle' => 'A'.fake()->numerify('##'),
        ];
    }
}
