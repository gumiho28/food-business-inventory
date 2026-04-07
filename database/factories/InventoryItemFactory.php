<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventoryItem>
 */
class InventoryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function definition(): array
        {
            return [
                'name' => $this->faker->randomElement(['Chicken Breast', 'Soy Sauce', 'Garlic', 'Onions', 'Cooking Oil', 'Flour', 'Pork Belly', 'Black Pepper']),
                'category' => $this->faker->randomElement(['Meat', 'Condiment', 'Produce', 'Dry Goods']),
                'description' => $this->faker->sentence(),
                'quantity' => $this->faker->randomFloat(2, 5, 100),
                'unit' => $this->faker->randomElement(['kg', 'liters', 'pcs', 'grams']),
            ];
        }
}
