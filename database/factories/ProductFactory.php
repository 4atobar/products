<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => $this->faker->words(nb: 3, asText: true),
            'price'       => $this->faker->randomFloat(nbMaxDecimals: 2, min: 1, max: 9999),
            'category_id' => Category::inRandomOrder()->value('id')
                             ?? Category::factory()->create()->id,
            'in_stock'    => $this->faker->boolean(chanceOfGettingTrue: 80),
            'rating'      => $this->faker->randomFloat(nbMaxDecimals: 1, min: 0, max: 5),
        ];
    }

    public function inStock(): static
    {
        return $this->state(['in_stock' => true]);
    }

    public function outOfStock(): static
    {
        return $this->state(['in_stock' => false]);
    }
}
