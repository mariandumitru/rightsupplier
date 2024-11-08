<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserAndCompanySeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(MerchantCategorySeeder::class);
        $this->call(WorldSeeder::class);
        $this->call(GlobalSeeder::class);
    }
}
