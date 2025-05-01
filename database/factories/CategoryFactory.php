<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition()
    {
        $name = $this->faker->unique()->word;
        $slug = strtolower(Str::slug($name));

        return [
            'name'           => $name,
            'name_ro'        => $this->faker->unique()->word,
            'slug'           => $slug,
            'description'    => $this->faker->sentence,
            'description_ro' => $this->faker->sentence,
            'image_url'      => $this->faker->imageUrl(640, 480, 'cats', true, 'Faker'),
            'position'       => $this->faker->numberBetween(1, 100),
        ];
    }
}
