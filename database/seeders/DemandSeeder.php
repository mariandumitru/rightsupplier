<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Subcategory;
use App\Services\Demand\DemandServiceInterface;
use Illuminate\Database\Seeder;

class DemandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();
        $subcategoriesIds = Subcategory::all()->pluck('id')->toArray();

        foreach ($companies->chunk(1000) as $chunk) {
            foreach ($chunk->pluck('id')->toArray() as $id) {
                Demand::create(
                    [
                        'company_id' => $id,
                        'subcategory_id' => fake()->randomElement($subcategoriesIds),
                        'description' => fake()->text('100'),
                        'quantity' => rand(1, 100),
                        'budget' => rand(1, 100),
                        'certifications' => null,
                        'specifications' => null,
                        'urgency_level' => fake()->randomElement(DemandServiceInterface::URGENCIES),
                        'order_frequency' => fake()->randomElement(DemandServiceInterface::ORDER_FREQUENCIES),
                    ]
                );
            }
        }
    }
}
