<?php

namespace App\Providers;

use App\Events\DemandCreatedEvent;
use App\Events\OfferingCreatedEvent;
use App\Listeners\CreateLeadFromDemandListener;
use App\Listeners\CreateLeadFromOfferingListener;
use App\Listeners\SendDemandCreatedNotificationListener;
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
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        DemandCreatedEvent::class => [
            SendDemandCreatedNotificationListener::class,
            CreateLeadFromDemandListener::class,
        ],
        OfferingCreatedEvent::class => [
            CreateLeadFromOfferingListener::class,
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
