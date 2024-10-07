<?php

namespace App\Jobs;

use App\Models\Demand;
use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteOfferings implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly Offering $offering,
        private readonly LeadsServiceInterface $leadsService
    )
    {
    }

    public function handle(): void
    {
        $demands = Demand::where('subcategory_id', $this->offering->subcategory_id)->get();

        foreach ($demands as $demand) {
            $this->leadsService->deleteDemandFromLeads($demand->id);
        }

        $this->offering->delete();
    }
}
