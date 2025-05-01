<?php

namespace Database\Factories;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubcategoryFactory extends Factory
{
    protected $model = Subcategory::class;

    public function definition(): array
    {
        return [
            'name'           => $this->faker->unique()->word,
            'name_ro'        => $this->faker->unique()->word,
            'description_ro' => $this->faker->sentence,
            'description'    => $this->faker->sentence,
            'category_id'    => Category::factory(),
            'image_url'      => $this->faker->imageUrl(640, 480, 'cats', true, 'Faker'),
        ];
    }
}
