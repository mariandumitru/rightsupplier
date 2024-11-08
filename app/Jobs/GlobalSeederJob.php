<?php

namespace App\Jobs;

use App\Models\Address;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\Subcategory;
use App\Models\User;
use App\Services\Demand\DemandServiceInterface;
use App\Services\User\UserServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class GlobalSeederJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private int $start, private int $chunkSize)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach (range(1, $this->chunkSize) as $index) {
            try {
                $company = $this->createCompany();
                $this->createAddress($company);
                $user = $this->createUSer($company);
                $this->addOfferOrDemand($user);
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }
    }

    private function createCompany(): Company
    {
        return Company::create(
            [
                'name'                  => fake()->name,
                'email'                 => fake()->email,
                'phone'                 => fake()->phoneNumber,
                'has_details_completed' => false,
                'description'           => fake()->text('50'),
                'website'               => fake()->url,
                'is_active'             => true,
                'locations'             => null,
                'credits'               => rand(0, 100),
            ]
        );
    }

    private function createUser(Company $company): User
    {
        $user = User::create(
            [
                'first_name' => fake()->firstName,
                'last_name'  => fake()->lastName,
                'company_id' => $company->id,
                'stripe_id'  => null,
                'email'      => $company->email,
                'password'   => Hash::make(ucfirst(fake()->text(10)) . rand(1, 9) . "!"),
                'is_admin'   => false,
                'deleted_at' => null,
                'is_active'  => true,
            ]
        );

        $role = Role::firstOrCreate(['name' => fake()->randomElement([UserServiceInterface::ROLE_BUYER, UserServiceInterface::ROLE_SELLER])]);
        $user->assignRole($role);

        return $user;
    }

    private function addOfferOrDemand(User $user): void
    {
        $subcategoriesIds = Subcategory::all()->pluck('id')->toArray();

        if ($user->hasRole(UserServiceInterface::ROLE_BUYER)) {
            $this->createDemand($user, $subcategoriesIds);
        }

        if ($user->hasRole(UserServiceInterface::ROLE_SELLER)) {
            $this->createOffer($user, $subcategoriesIds);
        }
    }

    private function createDemand(User $user, array $subcategoriesIds): void
    {
        Demand::create(
            [
                'company_id'      => $user->company->id,
                'subcategory_id'  => fake()->randomElement($subcategoriesIds),
                'description'     => fake()->text('100'),
                'quantity'        => rand(1, 100),
                'budget'          => rand(1, 100),
                'certifications'  => null,
                'specifications'  => null,
                'urgency_level'   => fake()->randomElement(DemandServiceInterface::URGENCIES),
                'order_frequency' => fake()->randomElement(DemandServiceInterface::ORDER_FREQUENCIES),
            ]
        );
    }

    private function createOffer(User $user, array $subcategoriesIds): void
    {
        Offering::create(
            [
                'subcategory_id' => fake()->randomElement($subcategoriesIds),
                'company_id'     => $user->company->id,
            ]
        );
    }

    private function createAddress(Company $company): void
    {
        $countries = Country::all();

        /** @var Country $country */
        $country = fake()->randomElement($countries);

        $states = $country->states;
        $state = null;
        $city = null;

        if (!is_null($states)) {
            $state = fake()->randomElement($states);
            $city = fake()->randomElement($state->cities);
        }

        if (is_null($city)) {
            $city = fake()->randomElement($country->cities);
        }

        Address::create(
            [
                'company_id'   => $company->id,
                'country'      => $country->name,
                'country_code' => $country->iso2,
                'state'        => $state?->name ?? null,
                'city'         => $city->name,
                'continent'    => $country->region,
                'region'       => $country->subregion,
                'address'      => fake()->address,
            ]
        );
    }
}
