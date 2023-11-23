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
        $categoryId = $event->demand->category->id;

        Company::whereHas('offerings', function ($query) use ($categoryId) {
            $query->where('id', $categoryId);
        })->with(['user', 'offerings'])
               ->chunk(self::MAX_COMPANIES_LIMIt, function ($companies) use ($categoryId) {
                   foreach ($companies as $company) {
                       if ($company->user) {
                           $company->user->notify(new LeadNotification($categoryId, $company->name));
                       }
                   }
               });
    }
}
