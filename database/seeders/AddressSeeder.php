<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();
        foreach ($companies->chunk(1000) as $chunk) {
            foreach ($chunk->pluck('id')->toArray() as $id) {

                if ($id % 2 === 0) {
                    continue;
                }

                Address::create(
                    [
                        'company_id' => $id,
                        'country' => fake()->country,
                        'country_code' => fake()->countryCode,
                        'state' => fake()->city,
                        'city' => fake()->city,
                        'continent' => 'Europe',
                        'region' => 'Europe',
                        'address' => fake()->address,
                    ]
                );
            }
        }
    }
}
