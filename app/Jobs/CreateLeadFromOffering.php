<?php

namespace App\Jobs;

use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateLeadFromOffering implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly LeadsServiceInterface $leadsService,
        private readonly Offering              $offering,
    )
    {
    }

    public function handle(): void
    {
        $this->leadsService->bulkCreateFromOffering($this->offering);
    }
}
