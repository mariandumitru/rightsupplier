<?php

namespace App\Providers;

use App\Services\Address\AddressService;
use App\Services\Address\AddressServiceInterface;
use App\Services\Campaign\CampaignService;
use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Category\CategoryService;
use App\Services\Category\CategoryServiceInterface;
use App\Services\Company\CompanyService;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Contact\ContactService;
use App\Services\Contact\ContactServiceInterface;
use App\Services\Credit\CreditService;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Demand\DemandService;
use App\Services\Demand\DemandServiceInterface;
use App\Services\File\FileService;
use App\Services\File\FileServiceInterface;
use App\Services\Invoice\InvoicingServiceInterface;
use App\Services\Invoice\OblioClient;
use App\Services\Lead\LeadsService;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Log\PaymentLogger;
use App\Services\Log\PaymentLoggerInterface;
use App\Services\Mail\MailService;
use App\Services\Mail\MailServiceInterface;
use App\Services\Notification\MailNotificationServiceInterface;
use App\Services\Notification\NotificationService;
use App\Services\Notification\NotificationServiceInterface;
use App\Services\Offerings\OfferingsService;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Services\Opportunity\OpportunityService;
use App\Services\Opportunity\OpportunityServiceInterface;
use App\Services\Pages\PagesService;
use App\Services\Pages\PagesServiceInterface;
use App\Services\Payment\PaymentService;
use App\Services\Payment\PaymentServiceInterface;
use App\Services\PhoneService;
use App\Services\PhoneServiceInterface;
use App\Services\Purchase\PurchaseService;
use App\Services\Purchase\PurchaseServiceInterface;
use App\Services\Search\SearchService;
use App\Services\Search\SearchServiceInterface;
use App\Services\SendgridEmailClient;
use App\Services\SEO\SeoService;
use App\Services\SEO\SeoServiceInterface;
use App\Services\Settings\SettingsService;
use App\Services\Settings\SettingsServiceInterface;
use App\Services\Stats\StatsService;
use App\Services\Stats\StatsServiceInterface;
use App\Services\Subcategory\SubcategoryService;
use App\Services\Subcategory\SubcategoryServiceInterface;
use App\Services\Transaction\TransactionsHistoryService;
use App\Services\Transaction\TransactionsHistoryServiceInterface;
use App\Services\User\UserService;
use App\Services\User\UserServiceInterface;
use App\Services\Verification\AnafClient;
use App\Services\Verification\CompanyVerificationServiceInterface;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SubcategoryServiceInterface::class, SubcategoryService::class);
        $this->app->bind(AddressServiceInterface::class, AddressService::class);
        $this->app->bind(CompanyServiceInterface::class, CompanyService::class);
        $this->app->bind(PagesServiceInterface::class, PagesService::class);
        $this->app->bind(LeadsServiceInterface::class, LeadsService::class);
        $this->app->bind(DemandServiceInterface::class, DemandService::class);
        $this->app->bind(OfferingsServiceInterface::class, OfferingsService::class);
        $this->app->bind(PaymentServiceInterface::class, PaymentService::class);
        $this->app->bind(PurchaseServiceInterface::class, PurchaseService::class);
        $this->app->bind(SearchServiceInterface::class, SearchService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(CampaignServiceInterface::class, CampaignService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(FileServiceInterface::class, FileService::class);
        $this->app->bind(CreditServiceInterface::class, CreditService::class);
        $this->app->bind(SeoServiceInterface::class, SeoService::class);
        $this->app->bind(CategoryServiceInterface::class, CategoryService::class);
        $this->app->bind(MailServiceInterface::class, MailService::class);
        $this->app->bind(PhoneServiceInterface::class, PhoneService::class);
        $this->app->bind(StatsServiceInterface::class, StatsService::class);
        $this->app->bind(SettingsServiceInterface::class, SettingsService::class);
        $this->app->bind(MailNotificationServiceInterface::class, SendgridEmailClient::class);
        $this->app->bind(OpportunityServiceInterface::class, OpportunityService::class);
        $this->app->bind(ContactServiceInterface::class, ContactService::class);
        $this->app->bind(InvoicingServiceInterface::class, OblioClient::class);
        $this->app->bind(CompanyVerificationServiceInterface::class, AnafClient::class);
        $this->app->bind(TransactionsHistoryServiceInterface::class, TransactionsHistoryService::class);
        $this->app->bind(PaymentLoggerInterface::class, PaymentLogger::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceRootUrl(config('app.url'));
        URL::forceScheme('https');
    }
}
