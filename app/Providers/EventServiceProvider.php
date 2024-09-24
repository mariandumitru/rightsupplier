<?php

namespace App\Providers;

use App\Events\ContactMessageCreated;
use App\Events\DemandCreatedEvent;
use App\Events\OfferingCreatedEvent;
use App\Events\PendingSubcategoryCreated;
use App\Listeners\CreateLanguageSetting;
use App\Listeners\CreateLeadFromDemandListener;
use App\Listeners\CreateLeadFromOfferingListener;
use App\Listeners\SendContactMessageCreatedNotificationListener;
use App\Listeners\SendDemandCreatedNotificationListener;
use App\Listeners\SendLeadNotificationListener;
use App\Listeners\SendNewUserRegistered;
use App\Listeners\SendPendingSubcategoryCreatedNotification;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class           => [
            SendWelcomeEmail::class,
            SendEmailVerificationNotification::class,
            CreateLanguageSetting::class,
            SendNewUserRegistered::class,
        ],
        DemandCreatedEvent::class   => [
            SendLeadNotificationListener::class,
            CreateLeadFromDemandListener::class,
            SendDemandCreatedNotificationListener::class,
        ],
        OfferingCreatedEvent::class => [
            CreateLeadFromOfferingListener::class,
        ],
        PendingSubcategoryCreated::class => [
            SendPendingSubcategoryCreatedNotification::class
        ],
        ContactMessageCreated::class => [
            SendContactMessageCreatedNotificationListener::class
        ]
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
