<?php

namespace App\Listeners;

use App\Events\DemandCreatedEvent;
use App\Models\Demand;
use App\Models\User;
use App\Notifications\DemandCreatedNotification;

class SendDemandCreatedNotificationListener
{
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
        /** @var Demand $demand */
        $demand   = $event->demand;
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify(new DemandCreatedNotification($demand));
        }
    }
}
