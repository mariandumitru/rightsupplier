<?php

namespace App\Services\Demand;

use App\Events\DemandCreatedEvent;
use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemand(LeadsServiceInterface $leadsService, array $validated): Demand
    {
        try {
            $demand = Demand::where(
                [
                    'company_id'        => $validated['company_id'],
                    'subcategory_id' => $validated['subcategory_id'],
                ]
            )->first();

            if (is_null($demand)) {
                $demand = Demand::create(
                    [
                        'company_id'     => $validated['company_id'],
                        'subcategory_id' => $validated['subcategory_id'],
                        'description'    => $validated['description'] ?? '',
                        'quantity'       => $validated['quantity'] ?? null,
                    ]
                );

                event(new DemandCreatedEvent($demand));
            }
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not create demand. Got: %s', $e->getMessage()));

            throw new Exception($e->getMessage());
        }

        return $demand;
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
