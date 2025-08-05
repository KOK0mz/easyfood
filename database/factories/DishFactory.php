<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dish>
 */
class DishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "restaurant_id" => \App\Models\Restaurant::inRandomOrder()->first()?->id ?? \App\Models\Restaurant::factory(),
            "code" => $this->faker->unique()->word(),
            "description" => $this->faker->sentence(),
            "price" => $this->faker->randomFloat(2, 5, 100),
        ];
    }
}
