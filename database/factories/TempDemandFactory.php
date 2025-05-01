<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Demand>
 */
class TempDemandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid'            => $this->faker->uuid,
            'category_id'     => Category::factory(),
            'subcategory_id'  => Subcategory::factory(),
            'description'     => $this->faker->sentence,
            'quantity'        => $this->faker->numberBetween(1, 100),
            'budget'          => $this->faker->numberBetween(100, 10000),
            'certifications'  => $this->faker->word,
            'specifications'  => $this->faker->sentence,
            'urgency_level'   => 'urgent',
            'order_frequency' => 'weekly',
        ];
    }
}
