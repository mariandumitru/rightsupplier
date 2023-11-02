<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->word,
            'description' => $this->faker->sentence,
            'category_id' => Category::factory(),
            'price' => $this->faker->randomFloat(2, 5, 1500),  // Random price between 5 and 1500.
        ];
    }
}
