<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Seeder;

class CategoryProductServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Category::NAMES_DESCRIPTIONS_MAP as $categoryName => $description) {
            $category = Category::create(
                [
                    'name' => $categoryName,
                    'description' => $description,
                    'image_url' => Category::NAMES_IMAGES_MAP[$categoryName] ?? 'https://ivanmisner.com/wp-content/uploads/2010/11/Products-and-Services.png'
                ]
            );

            if (isset(Product::NAMES[$categoryName])) {
                foreach (Product::NAMES[$categoryName] as $productName) {
                    Product::create([
                                        'name'        => $productName,
                                        'category_id' => $category->id,
                                    ]);
                }
            }

            if (isset(Service::NAMES[$categoryName])) {
                foreach (Service::NAMES[$categoryName] as $serviceName) {
                    Service::create([
                                        'name'        => $serviceName,
                                        'category_id' => $category->id,
                                    ]);
                }
            }
        }
    }
}
