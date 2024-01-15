<?php

namespace Database\Factories;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubcategoryFactory extends Factory
{
    protected $model = Subcategory::class;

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
