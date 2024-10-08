<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;

class DeleteDemandFromLeads implements ShouldQueue
{
    use Queueable;

    public function __construct(private Collection $leads, private int $demandId)
    {
    }

    public function handle(): void
    {
        foreach ($this->leads as $lead) {
            $demandsIds = $lead->demands_ids;
            $index      = array_keys($demandsIds, $this->demandId)[0];
            array_splice($demandsIds, $index, 1);

            $lead->demands_ids = $demandsIds;
            $lead->save();

            if (count($lead->demands_ids) === 0) {
                $lead->delete();
            }
        }
    }
}
