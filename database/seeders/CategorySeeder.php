<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Services\Category\CategoryServiceInterface;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (CategoryServiceInterface::NAMES_DESCRIPTIONS_MAP as $categoryName => $description) {
            Category::create(
                [
                    'name'        => $categoryName,
                    'description' => $description,
                    'image_url'   => CategoryServiceInterface::NAMES_IMAGES_MAP[$categoryName] ?? 'https://ivanmisner.com/wp-content/uploads/2010/11/Products-and-Services.png',
                ]
            );
        }
    }
}
