<?php

namespace App\Jobs;

use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CreateLeadFromDemand implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Demand $demand)
    {
    }

    public function handle(LeadsServiceInterface $leadsService): void
    {
        try {
            $leadsService->bulkCreateFromDemand($this->demand);
        } catch (\Exception $e) {
            Log::error(sprintf('Could not create bulk leads from demand. Got : %s', $e->getMessage()));
        }
    }
}
