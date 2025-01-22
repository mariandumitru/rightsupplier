<?php

namespace App\Jobs;

use App\Services\Demand\DemandServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteTempDemands implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
    }

    /**
     * Execute the job.
     */
    public function handle(DemandServiceInterface $demandService): void
    {
        $tempDemands = $demandService->getTempDemands();

        foreach ($tempDemands as $tempDemand) {
            $tempDemand->delete();
        }
    }
}
