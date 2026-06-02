<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Enums\ExpenseType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type'        => fake()->randomElement(ExpenseType::cases())->value,
            'description' => fake()->sentence(),
            'amount'      => fake()->randomFloat(2, 100, 2000),
            'mileage'     => fake()->optional()->numberBetween(1000, 100000),
            'date'        => fake()->date(),
            'notes'       => fake()->optional()->paragraph(),
        ];
    }
}
