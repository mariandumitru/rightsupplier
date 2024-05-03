<?php

namespace App\Services\Demand;

use App\Events\DemandCreatedEvent;
use App\Models\Demand;
use App\Models\Subcategory;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Support\Collection;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemand(LeadsServiceInterface $leadsService, array $validated): Demand
    {
        $demand = Demand::where(
            [
                'user_id'        => $validated['user_id'],
                'subcategory_id' => $validated['subcategory_id'],
            ]
        )->first();

        if (is_null($demand)) {
            $demand = Demand::create(
                [
                    'user_id'        => $validated['user_id'],
                    'company_id'     => $validated['company_id'],
                    'subcategory_id' => $validated['subcategory_id'],
                    'description'    => $validated['description'],
                    'quantity'       => $validated['quantity'] ?? null,
                ]
            );

            event(new DemandCreatedEvent($demand));
        }

        return $demand;
    }

    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void
    {
        $leads = $demand->leads;
        $leadsService->deleteDemandFromLeads($leads);
        $demand->delete();
    }

    public function getDemandsGroupedByCategory(): Collection
    {
        $company = $this->authUserCompany();

        return $company->demands
            ->mapToGroups(function ($demand) {
                $categoryId = $demand->subcategory->category->id;

                return [$categoryId => $demand];
            });
    }

    public function getDemands(array $demandsIds): Collection
    {
        return Demand::whereIn('id', $demandsIds)->get();
    }
}
