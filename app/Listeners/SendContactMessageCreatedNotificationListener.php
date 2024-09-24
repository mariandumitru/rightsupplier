<?php

namespace App\Listeners;

use App\Events\ContactMessageCreated;
use App\Models\User;
use App\Notifications\PendingSubcategoryCreatedNotification;
use App\Notifications\SendContactMessageCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendContactMessageCreatedNotificationListener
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
    public function handle(ContactMessageCreated $event): void
    {
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify(new SendContactMessageCreatedNotification());
        }
    }
}
