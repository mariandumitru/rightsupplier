<?php

namespace App\Listeners;

use App\Events\DemandCreatedEvent;
use App\Models\Company;
use App\Notifications\LeadNotification;

class SendDemandCreatedNotificationListener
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
    public function handle(DemandCreatedEvent $event): void
    {
        $subcategoryId = $event->demand->subcategory->id;

        Company::whereHas('offerings', function ($query) use ($subcategoryId) {
            $query->where('id', $subcategoryId);
        })->with(['user', 'offerings'])
               ->chunk(self::MAX_COMPANIES_LIMIt, function ($companies) use ($subcategoryId) {
                   foreach ($companies as $company) {
                       if ($company->user) {
                           $company->user->notify(new LeadNotification($company->name));
                       }
                   }
               });
    }
}
