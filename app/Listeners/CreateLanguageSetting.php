<?php

namespace App\Listeners;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Events\Registered;

class CreateLanguageSetting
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
        $languageCode = session('language') ?? request()->getPreferredLanguage(['en', 'ro']);

        /** @var User $user */
        $user = $event->user;
        Setting::create(['user_id' => $user->id, 'name' => 'language', 'value' => $languageCode]);
    }
}
