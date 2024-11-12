<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10000) as $index) {
            Company::create(
                [
                    'name' => fake()->name,
                    'email' => fake()->email,
                    'phone' => fake()->phoneNumber,
                    'has_details_completed' => false,
                    'description' => fake()->text('100'),
                    'website' => fake()->url,
                    'is_active' => true,
                    'locations' => null,
                    'credits' => 20,
                ]
            );
        }
    }
}
