<?php

namespace App\Listeners;

use App\Events\PendingSubcategoryCreated;
use App\Models\User;
use App\Notifications\PendingSubcategoryCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendPendingSubcategoryCreatedNotification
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
    public function handle(PendingSubcategoryCreated $event): void
    {
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify(new PendingSubcategoryCreatedNotification());
        }
    }
}
