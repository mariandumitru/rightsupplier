<?php

namespace Database\Seeders;

use App\Jobs\CreateLeadFromOffering;
use App\Models\Company;
use App\Models\Offering;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class OfferingSeeder extends Seeder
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
                $offering = Offering::create(
                    [
                        'company_id' => $id,
                        'subcategory_id' => fake()->randomElement($subcategoriesIds),
                    ]
                );

                CreateLeadFromOffering::dispatch($offering);
            }
        }
    }
}
