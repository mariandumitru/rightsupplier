<?php

namespace App\Jobs;

use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateLeadFromDemand implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Demand $demand)
    {
    }

    public function handle(LeadsServiceInterface $leadsService): void
    {
        $leadsService->bulkCreateFromDemand($this->demand);
    }
}
