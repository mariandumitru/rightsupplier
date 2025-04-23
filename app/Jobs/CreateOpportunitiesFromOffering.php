<?php

namespace App\Jobs;

use App\Models\Demand;
use App\Models\Offering;
use App\Models\Opportunity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateOpportunitiesFromOffering implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly Offering $offering)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $company = $this->offering->company;

        $demands = Demand::where('subcategory_id', $this->offering->subcategory_id)
                         ->whereHas('buyer', fn($q) => $q->where('id', '!=', $company->id))
                         ->with(['buyer', 'subcategory.category'])
                         ->get();

        if ($demands->isEmpty()) {
            return;
        }

        $existing = Opportunity::where('offering_id', $this->offering->id)
                               ->whereIn('demand_id', $demands->pluck('id')->unique())
                               ->pluck('demand_id')
                               ->flip();

        foreach ($demands as $demand) {
            if (isset($existing[$demand->id])) {
                continue;
            }

            Opportunity::create(
                [
                    'offering_id' => $this->offering->id,
                    'demand_id'   => $demand->id,
                    'supplier_id' => $company->id,
                    'category_id' => $demand->subcategory->category->id ?? null,
                    'is_locked'   => true,
                ]
            );
        }
    }
}
