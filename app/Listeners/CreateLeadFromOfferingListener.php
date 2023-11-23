<?php

namespace App\Listeners;

use App\Events\OfferingCreatedEvent;
use App\Services\Lead\LeadsServiceInterface;

class CreateLeadFromOfferingListener
{
    public function __construct(public LeadsServiceInterface $leadsService)
    {
    }

    public function handle(OfferingCreatedEvent $event): void
    {
        $offering  = $event->offering;
        $this->leadsService->bulkCreateFromOffering($offering);
    }
}
