<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PgCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Category::create(
            [
                'name' => 'Category 1',
                'name_ro' => 'Category 1 RO',
                'slug' => 'category-1',
                'description' => 'Category 1 description',
                'description_ro' => 'Category 1 description RO',
                'image_url',
                'position',
            ]
        );
//        try {
//            $categoriesFile = base_path('database/seeders/json/categories.json');
//            $categoriesData = json_decode(File::get($categoriesFile), true);
//
//            if (empty($categoriesData)) {
//                throw new \Exception("JSON file is empty or invalid.");
//            }
//
//            DB::transaction(function () use ($categoriesData) {
//                Category::insert($categoriesData);
//
//                DB::statement("SELECT setval(pg_get_serial_sequence('categories', 'id'), COALESCE((SELECT MAX(id) FROM categories), 1), false)");
//            });
//
//        } catch (\Exception $e) {
//            $this->command->error($e->getMessage());
//
//            Log::error($e->getMessage());
//        }
    }
}
