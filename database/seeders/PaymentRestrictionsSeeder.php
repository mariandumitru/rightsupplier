<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\Product;
use App\Models\PaymentRestriction;
use Illuminate\Database\Seeder;

class PaymentRestrictionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (PaymentMethod::values() as $method) {
            foreach (Product::generalValues() as $product) {
                PaymentRestriction::firstOrCreate(
                    ['payment_method' => $method, 'product' => $product],
                    ['is_allowed' => true, 'start_at' => null, 'end_at' => null]
                );
            }
        }
    }
}
