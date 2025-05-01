<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfferingFactory extends Factory
{

    public function definition(): array
    {
        return [
            'company_id'     => Company::factory(),
            'subcategory_id' => Subcategory::factory(),
        ];
    }
}
