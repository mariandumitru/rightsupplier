<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use Illuminate\Auth\Events\Registered;

class SendNewUserRegistered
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
    public function handle(Registered $event): void
    {
        /** @var User $user */
        $user   = $event->user;
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify(new NewUserRegisteredNotification($user));
        }
    }
}
