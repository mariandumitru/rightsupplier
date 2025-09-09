<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DeleteDemandFromLeads implements ShouldQueue
{
    use Queueable;

    public function __construct(private Collection $leads, private int $demandId)
    {
    }

    public function handle(): void
    {
        foreach ($this->leads as $lead) {
            DB::table('demand_lead')->where(['demand_id' => $this->demandId, 'lead_id' => $lead->id])->delete();
            $existingLeadDemands = DB::table('demand_lead')->where('lead_id', $lead->id)->exists();
            if (!$existingLeadDemands) {
                $lead->delete();
            }
        }
    }
}
