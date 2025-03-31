<?php

namespace App\Jobs;

use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CreateLeadFromOffering implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Offering $offering)
    {
    }

    public function handle(LeadsServiceInterface $leadsService): void
    {
        $leadsService->bulkCreateFromOffering($this->offering);
    }
}
