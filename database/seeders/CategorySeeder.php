<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoriesData = [
            'building_materials' => [
                'Building materials',
                'Materiale de constructii',
            ],
            'furniture'          => [
                'Furniture & Decor',
                'Mobilier si decoratiuni',
            ],
            'textile'            => [
                'Textile',
                'Textile',
            ],
            'kitchen_equipment'  => [
                'Kitchen equipment',
                'Echipamente bucatarie',
            ],
            'tableware'          => [
                'Tableware',
                'Vesela',
            ],
            'electronic_systems' => [
                'Electronic systems',
                "Sisteme electronice",
            ],
            'food'               => [
                'Food',
                'Alimente',
            ],
            'beverages'          => [
                'Beverages',
                'Bauturi',
            ],
            'hotel_facilities'   => [
                'Hotel facilities/equipment',
                'Dotari hoteliere',
            ],
            'services'           => [
                'Services',
                "Servicii",
            ],
            'cleaning_supplies'  => [
                'Cleaning supplies',
                'Articole de curătenie',
            ],
            'software'           => [
                'Software',
                'Software',
            ],
        ];

        foreach ($categoriesData as $key => $datum) {
            $category = Category::where('name', $key)->first();
            $category->update(
                [
                    'name' => $datum[0],
                    'name_ro' => $datum[1]
                ]
            );
        }
    }
}
