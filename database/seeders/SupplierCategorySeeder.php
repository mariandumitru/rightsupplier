<?php

namespace Database\Seeders;

use App\Models\SupplierCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Construction & Infrastructure Suppliers',
            'Furniture & Decor Suppliers',
            'Kitchen Equipment Suppliers',
            'Tableware Suppliers',
            'Bedding & Linens Suppliers',
            'Electronics & Appliances Suppliers',
            'Food & Beverage Suppliers',
            'Cleaning Supplies Suppliers',
            'Professional Services Providers',
            'Miscellaneous Supplies Suppliers'
        ];

        foreach ($categories as $categoryName) {
            SupplierCategory::create(['name' => $categoryName]);
        }
    }
}
