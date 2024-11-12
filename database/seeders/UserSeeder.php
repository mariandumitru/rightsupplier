<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Services\User\UserServiceInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();
        foreach ($companies->chunk(1000) as $chunk) {
            foreach ($chunk->pluck('id')->toArray() as $id) {
                $user = User::create(
                    [
                        'first_name' => fake()->firstName(),
                        'last_name' => fake()->lastName(),
                        'company_id' => $id,
                        'stripe_id' => null,
                        'email' => fake()->email,
                        'password' => Hash::make('Aaaaaaaa7&'),
                        'is_admin' => false,
                        'deleted_at' => null,
                        'is_active' => true,
                    ]
                );

                $role = Role::firstOrCreate(['name' => fake()->randomElement([UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER])]);
                $user->assignRole($role);
            }
        }
    }
}
