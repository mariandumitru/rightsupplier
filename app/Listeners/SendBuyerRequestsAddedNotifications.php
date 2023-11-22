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
        $categoryId = $event->categoryId;

        Company::whereHas('offeredCategories', function ($query) use ($categoryId) {
            $query->where('id', $categoryId);
        })->with(['user', 'offeredCategories'])
               ->chunk(self::MAX_COMPANIES_LIMIt, function ($companies) use ($categoryId) {
                   foreach ($companies as $company) {
                       if ($company->user) {
                           $company->user->notify(new BuyerRequestsAddedNotification($categoryId, $company->name));
                       }
                   }
               });
    }
}
