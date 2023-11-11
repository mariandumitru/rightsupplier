<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserAndCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createSupplierUser();
        $this->createBuyerUser();
    }

    private function createSupplierUser(): void
    {
        $company = $this->createSupplierCompany();
        User::create([
                         'company_id'             => $company->id,
                         'is_admin'               => false,
                         'is_active'              => true,
                         'email'                  => $company->email,
                         'password'               => '$2y$10$Ff76/PuLJEniDUmjgzquBuumaVyKB8tUZKaRwhEhvWI2Is2il1CNa',
                         'first_name'             => 'Supplier',
                         'last_name'              => 'Marian',
                         'stripe_account_enabled' => false,
                     ]);
        $this->createSupplierAddress($company);
    }

    private function createBuyerUser(): void
    {
        $company = $this->createBuyerCompany();
        User::create([
                         'company_id'             => $company->id,
                         'is_admin'               => false,
                         'is_active'              => true,
                         'email'                  => $company->email,
                         'password'               => '$2y$10$Ff76/PuLJEniDUmjgzquBuumaVyKB8tUZKaRwhEhvWI2Is2il1CNa',
                         'first_name'             => 'Buyer',
                         'last_name'              => 'Marian',
                         'stripe_account_enabled' => false,
                     ]);
        $this->createBuyerAddress($company);
    }

    private function createSupplierAddress(Company $company): void
    {
        Address::create(
            [
                'company_id'   => $company->id,
                'country'      => 'Romania',
                'country_code' => 'RO',
                'continent'    => 'Europe',
                'region'       => 'Eastern Europe',
                'state'        => 'Caraș-Severin County',
                'city'         => 'Băile Herculane',
                'address'      => 'Str. Patriotilor 9',
            ]
        );
    }

    private function createBuyerAddress(Company $company): void
    {
        Address::create(
            [
                'company_id'   => $company->id,
                'country'      => 'Romania',
                'country_code' => 'RO',
                'continent'    => 'Europe',
                'region'       => 'Eastern Europe',
                'state'        => 'Caraș-Severin County',
                'city'         => 'Băile Herculane',
                'address'      => 'Str. Patriotilor 9',
            ]
        );
    }

    private function createSupplierCompany(): Company
    {
        return Company::create(
            [
                'type'                  => 'supplier',
                'name'                  => 'Supplier',
                'email'                 => 'supplier@gmail.com',
                'phone'                 => '+40737014770',
                'has_details_completed' => true,
                'description'           => 'Providing supplies for restaurants and hotels',
                'website'               => 'https://www.supp.com',
                'tax_id'                => 'RO83373837',
                'vat_id'                => 'RO83373837',
                'mcc'                   => '5169',
                'is_active'             => true,
            ]
        );
    }

    private function createBuyerCompany(): Company
    {
        return Company::create(
            [
                'type'                  => 'buyer',
                'name'                  => 'Buyer',
                'email'                 => 'buyer@gmail.com',
                'phone'                 => '+40737014770',
                'has_details_completed' => true,
                'description'           => 'Buying supplies for restaurants and hotels',
                'website'               => 'https://www.buyer.com',
                'tax_id'                => 'RO83993837',
                'vat_id'                => 'RO83993837',
                'mcc'                   => '5172',
                'is_active'             => true,
            ]
        );
    }
}
