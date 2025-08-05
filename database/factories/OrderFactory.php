<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id" => \App\Models\User::inRandomOrder()->first()?->id ?? \App\Models\User::factory(),
            "restaurant_id" => \App\Models\Restaurant::inRandomOrder()->first()?->id ?? \App\Models\Restaurant::factory(),
            "correlative" => $this->faker->unique()->numerify('####'),
            "status" => $this->faker->randomElement(['pending', 'preparing', 'delivering', 'completed', 'canceled']),
            "total" => $this->faker->randomFloat(2, 10, 100),
        ];
    }
}
