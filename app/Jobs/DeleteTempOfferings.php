<?php

namespace App\Jobs;

use App\Services\Offerings\OfferingsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteTempOfferings implements ShouldQueue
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
    public function handle(OfferingsServiceInterface $offeringsService): void
    {
        $tempOfferings = $offeringsService->getTempOfferings();

        foreach ($tempOfferings as $offering) {
            $offering->delete();
        }
    }
}
