<?php

namespace App\Services\Demand;

use App\Events\DemandCreatedEvent;
use App\Models\Demand;
use App\Models\Subcategory;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Exception;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemand(LeadsServiceInterface $leadsService, array $validated): void
    {
        $existingDemand = Demand::where(
            [
                'company_id'     => $validated['company_id'],
                'subcategory_id' => $validated['subcategory_id'],
            ]
        )->first();

        if (is_null($existingDemand)) {
            $demand = Demand::create(
                [
                    'company_id'           => $validated['company_id'],
                    'subcategory_id'       => $validated['subcategory_id'],
                    'description'          => $validated['description'],
                    'quantity'             => $validated['quantity'],
                    'establishment_status' => $validated['establishment_status'],
                ]
            );

            event(new DemandCreatedEvent($demand));
        }
    }

    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void
    {
        $leads = $demand->leads;
        $demand->delete();
        $leadsService->deleteOrphanedLeads($leads);
    }
}
