<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class NewCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcategories = [
            'disinfectants',
            'multi_surface_cleaners',
            'floor_cleaning',
            'glass_window_cleaners',
            'restroom_cleaning',
            'cleaning_tools',
            'laundry_detergents',
        ];

        foreach ($subcategories as $subcateg) {
            Subcategory::firstOrCreate(
                [
                    'category_id' => 12,
                    'name' => $subcateg,
                    'image_url' => $subcateg . ' image url',
                ]
            );
        }
    }
}
