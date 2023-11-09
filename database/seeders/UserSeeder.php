<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = $this->getUsers();

        foreach ($users as $user) {
            User::create($user);
        }
    }

    private function getUsers(): array
    {
        return [
            [
                'is_admin'    => true,
                'email'       => 'admin@rightsupplier.com',
                'password'    => '$2y$10$Ff76/PuLJEniDUmjgzquBuumaVyKB8tUZKaRwhEhvWI2Is2il1CNa',
                'name'        => 'Marian Admin',
                'user_type'   => 'admin',
                'phone'       => null,
                'country'     => null,
                'city'        => null,
                'state'       => null,
                'address'     => null,
                'description' => null,
                'website'     => null,
                'stripe_customer_id' => null,
                'stripe_account_id' => null,
                'stripe_account_enabled' => null,
                'tax_id'      => null,
                'vat_id'      => null,
            ],
            [
                'is_admin'    => false,
                'email'       => 'supplier@gmail.com',
                'password'    => '$2y$10$Ff76/PuLJEniDUmjgzquBuumaVyKB8tUZKaRwhEhvWI2Is2il1CNa',
                'name'        => 'Marian Supplier',
                'user_type'   => 'supplier',
                'phone'       => '+40737014770',
                'country'     => 'Romania',
                'city'        => 'Băile Herculane',
                'state'       => 'Caraș-Severin County',
                'address'     => 'Str. Patriotilor 9',
                'description' => 'Selling stuff',
                'website'     => 'https://www.supp.com',
                'stripe_customer_id' => null,
                'stripe_account_id' => null,
                'stripe_account_enabled' => null,
                'tax_id'      => 'RO72263787',
                'vat_id'      => 'RO72263787',
            ],
            [
                'is_admin'    => false,
                'email'       => 'buyer@gmail.com',
                'password'    => '$2y$10$Ff76/PuLJEniDUmjgzquBuumaVyKB8tUZKaRwhEhvWI2Is2il1CNa',
                'name'        => 'Marian Buyer',
                'user_type'   => 'buyer',
                'phone'       => '+40737014770',
                'country'     => 'Romania',
                'city'        => 'Băile Herculane',
                'state'       => 'Caraș-Severin County',
                'address'     => 'Str. Patriotilor 9',
                'description' => 'Buying stuff',
                'website'     => 'https://www.buyer.com',
                'stripe_customer_id' => null,
                'stripe_account_id' => null,
                'stripe_account_enabled' => null,
                'tax_id'      => 'RO72263789',
                'vat_id'      => 'RO72263789',
            ],
        ];
    }
}
