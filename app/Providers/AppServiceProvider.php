<?php

namespace App\Providers;

use App\Services\Address\AddressService;
use App\Services\Address\AddressServiceInterface;
use App\Services\Company\CompanyService;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Demand\DemandService;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsService;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Offerings\OfferingsService;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Services\Pages\PagesService;
use App\Services\Pages\PagesServiceInterface;
use App\Services\Payment\PaymentService;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\Purchase\PurchaseService;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Services\Product\ProductService;
use App\Services\Product\ProductServiceInterface;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Nnjeim\World\Models\Country;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
        $this->app->bind(AddressServiceInterface::class, AddressService::class);
        $this->app->bind(CompanyServiceInterface::class, CompanyService::class);
        $this->app->bind(PagesServiceInterface::class, PagesService::class);
        $this->app->bind(LeadsServiceInterface::class, LeadsService::class);
        $this->app->bind(DemandServiceInterface::class, DemandService::class);
        $this->app->bind(OfferingsServiceInterface::class, OfferingsService::class);
        $this->app->bind(PaymentServiceInterface::class, PaymentService::class);
        $this->app->bind(PurchaseServiceInterface::class, PurchaseService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');

        $codeToFlagMap = [
            'en' => Country::where('iso2', 'GB')->first()->emoji,
            'pl' => Country::where('iso2', 'PL')->first()->emoji,
            'ro' => Country::where('iso2', 'RO')->first()->emoji,
            'de' => Country::where('iso2', 'DE')->first()->emoji,
            'fr' => Country::where('iso2', 'FR')->first()->emoji,
            'es' => Country::where('iso2', 'ES')->first()->emoji,
        ];

        $codeToLanguageMap = [
            'en' => 'English',
            'ro' => 'Română',
            'pl' => 'Polski',
            'de' => 'Deutsch',
            'fr' => 'Français',
            'es' => 'Español',
        ];

        $flags = [];

        foreach ($codeToFlagMap as $code => $flag) {
            $flags[$code] = $flag;
        }

        View::share(['languages' => $codeToLanguageMap, 'flags' => $flags]);
    }
}
