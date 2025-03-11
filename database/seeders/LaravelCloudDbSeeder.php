<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\City;
use App\Models\Company;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Lead;
use App\Models\Offering;
use App\Models\PendingSubcategory;
use App\Models\Purchase;
use App\Models\Setting;
use App\Models\State;
use App\Models\Subcategory;
use App\Models\TempDemand;
use App\Models\TempOffering;
use App\Models\Timezone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Models\Role;

class LaravelCloudDbSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $addressFile = base_path('database/seeders/json/addresses.json');
            $addressData = json_decode(File::get($addressFile), true);
            Address::insert($addressData);

            $categoriesFile = base_path('database/seeders/json/categories.json');
            $categoriesData = json_decode(File::get($categoriesFile), true);
            Category::insert($categoriesData);

            $citiesFile = base_path('database/seeders/json/cities.json');
            $citiesData = json_decode(File::get($citiesFile), true);
            City::insert($citiesData);

            $companiesFile = base_path('database/seeders/json/companies.json');
            $companiesData = json_decode(File::get($companiesFile), true);
            Company::insert($companiesData);

            $countriesFile = base_path('database/seeders/json/countries.json');
            $countriesData = json_decode(File::get($countriesFile), true);
            Country::insert($countriesData);

            $currenciesFile = base_path('database/seeders/json/currencies.json');
            $currenciesData = json_decode(File::get($currenciesFile), true);
            Currency::insert($currenciesData);

            $languagesFile = base_path('database/seeders/json/languages.json');
            $languagesData = json_decode(File::get($languagesFile), true);
            Language::insert($languagesData);

            $leadsFile = base_path('database/seeders/json/leads.json');
            $leadsData = json_decode(File::get($leadsFile), true);
            Lead::insert($leadsData);

            $mediaFile = base_path('database/seeders/json/media.json');
            $mediaData = json_decode(File::get($mediaFile), true);
            Media::insert($mediaData);

            $merchant_category_codesFile = base_path('database/seeders/json/merchant_category_codes.json');
            $merchant_category_codesData = json_decode(File::get($merchant_category_codesFile), true);
            DB::table('merchant_category_codes')->insert($merchant_category_codesData);

            $migrationsFile = base_path('database/seeders/json/migrations.json');
            $migrationsData = json_decode(File::get($migrationsFile), true);
            DB::table('migrations')->insert($migrationsData);

            $model_has_permissionsFile = base_path('database/seeders/json/model_has_permissions.json');
            $model_has_permissionsData = json_decode(File::get($model_has_permissionsFile), true);
            DB::table('model_has_permissions')->insert($model_has_permissionsData);

            $model_has_rolesFile = base_path('database/seeders/json/model_has_roles.json');
            $model_has_rolesData = json_decode(File::get($model_has_rolesFile), true);
            DB::table('model_has_roles')->insert($model_has_rolesData);

            $offeringsFile = base_path('database/seeders/json/offerings.json');
            $offeringsData = json_decode(File::get($offeringsFile), true);
            Offering::insert($offeringsData);

            $pending_subcategoriesFile = base_path('database/seeders/json/pending_subcategories.json');
            $pending_subcategoriesData = json_decode(File::get($pending_subcategoriesFile), true);
            PendingSubcategory::insert($pending_subcategoriesData);

            $purchasesFile = base_path('database/seeders/json/purchases.json');
            $purchasesData = json_decode(File::get($purchasesFile), true);
            Purchase::insert($purchasesData);

            $rolesFile = base_path('database/seeders/json/roles.json');
            $rolesData = json_decode(File::get($rolesFile), true);
            Role::insert($rolesData);

            $settingsFile = base_path('database/seeders/json/settings.json');
            $settingsData = json_decode(File::get($settingsFile), true);
            Setting::insert($settingsData);

            $statesFile = base_path('database/seeders/json/states.json');
            $statesData = json_decode(File::get($statesFile), true);
            State::insert($statesData);

            $subcategoriesFile = base_path('database/seeders/json/subcategories.json');
            $subcategoriesData = json_decode(File::get($subcategoriesFile), true);
            Subcategory::insert($subcategoriesData);

            $temp_demandsFile = base_path('database/seeders/json/temp_demands.json');
            $temp_demandsData = json_decode(File::get($temp_demandsFile), true);
            TempDemand::insert($temp_demandsData);

            $temp_offeringsFile = base_path('database/seeders/json/temp_offerings.json');
            $temp_offeringsData = json_decode(File::get($temp_offeringsFile), true);
            TempOffering::insert($temp_offeringsData);

            $timezonesFile = base_path('database/seeders/json/timezones.json');
            $timezonesData = json_decode(File::get($timezonesFile), true);
            Timezone::insert($timezonesData);

            $usersFile = base_path('database/seeders/json/users.json');
            $usersData = json_decode(File::get($usersFile), true);
            User::insert($usersData);
        } catch (\Exception $e) {
            $this->command->error($e->getMessage());

            Log::error($e->getMessage());
        }
    }
}
