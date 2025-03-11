<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PgCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $categoriesFile = base_path('database/seeders/json/categories.json');
            $categoriesData = json_decode(File::get($categoriesFile), true);
            Category::insert($categoriesData);
        } catch (\Exception $e) {
            $this->command->error($e->getMessage());

            Log::error($e->getMessage());
        }
    }
}
