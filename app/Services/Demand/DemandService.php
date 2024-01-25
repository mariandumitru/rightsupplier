<?php

namespace App\Services\Demand;

use App\Events\DemandCreatedEvent;
use App\Models\Demand;
use App\Traits\AuthUser;
use Exception;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemands(array $validated): void
    {
        $company = $this->authUserCompany();
        $subCategoriesIds = $validated['subcategories_ids'];

        foreach ($subCategoriesIds as $subCategoryId) {
            $demand = Demand::firstOrCreate(
                [
                    'subcategory_id'       => $subCategoryId,
                    'company_id'           => $company->id,
                    'description'          => $validated['description'],
                    'quantity'             => $validated['quantity'] ?? null,
                    'establishment_status' => $validated['establishment_status'],
                ]
            );

            event(new DemandCreatedEvent($demand));
        }

        $existingSubcategoriesIds = $company->demands()->pluck('subcategory_id')->toArray();
        $subcategoriesIdsToDetach = array_diff($existingSubcategoriesIds, $subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $subcategoryId) {
            $this->delete($leadsService, $subcategoryId);
        }

    }
}
