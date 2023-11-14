<?php

namespace App\Listeners;

use App\Events\BuyerRequestsAdded;
use App\Models\Company;
use App\Notifications\BuyerRequestsAddedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendBuyerRequestsAddedNotifications
{
    private const MAX_COMPANIES_LIMIt = 500;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BuyerRequestsAdded $event): void
    {
        $categoriesIds = $event->categories;
        $companyId     = $event->companyId;

        Company::whereHas('offeredCategories', function ($query) use ($categoriesIds) {
            $query->whereIn('id', $categoriesIds);
        })->with(['user', 'offeredCategories'])
               ->chunk(self::MAX_COMPANIES_LIMIt, function ($companies) use ($categoriesIds, $companyId) {
                   foreach ($companies as $company) {
                       $companyOfferedCategoriesIds = $company->offeredCategories
                           ->pluck('id')
                           ->intersect($categoriesIds)
                           ->all();

                       if ($company->user && !empty($companyOfferedCategoriesIds)) {
                           $company->user->notify(new BuyerRequestsAddedNotification($companyOfferedCategoriesIds, $companyId));
                       }
                   }
               });
    }
}
