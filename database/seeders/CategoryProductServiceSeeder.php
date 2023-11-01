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
        foreach (Category::NAMES as $categoryName) {
            $category = Category::create(['name' => $categoryName]);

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
