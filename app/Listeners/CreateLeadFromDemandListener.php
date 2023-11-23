<?php

namespace App\Listeners;

use App\Events\DemandCreatedEvent;
use App\Services\Lead\LeadsServiceInterface;

class CreateLeadFromDemandListener
{
    public function __construct(public LeadsServiceInterface $leadsService)
    {
    }

    public function handle(DemandCreatedEvent $event): void
    {
        $demand = $event->demand;
        $this->leadsService->bulkCreateFromDemand($demand);
    }
}
