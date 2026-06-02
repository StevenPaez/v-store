<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'brand'         => fake()->randomElement(['Toyota', 'Honda', 'Ford', 'Chevrolet', 'Nissan', 'Volkswagen']),
            'model'         => fake()->randomElement(['Corolla', 'Civic', 'Mustang', 'Tracker', 'Versa', 'Gol']),
            'year'          => fake()->numberBetween(2000, 2025),
            'color'         => fake()->safeColorName(),
            'license_plate' => strtoupper(fake()->bothify('???-####')),
        ];
    }
}
