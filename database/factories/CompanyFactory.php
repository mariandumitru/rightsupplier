<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'                  => $this->faker->company,
            'email'                 => $this->faker->unique()->safeEmail,
            'phone'                 => $this->faker->phoneNumber,
            'has_details_completed' => true,
            'description'           => $this->faker->text(200),
            'website'               => $this->faker->url,
            'is_active'             => true,
            'locations'             => $this->faker->address,
            'credits'               => $this->faker->numberBetween(10, 100),
        ];
    }
}
