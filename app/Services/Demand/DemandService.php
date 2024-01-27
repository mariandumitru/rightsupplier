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
    public function createDemands(LeadsServiceInterface $leadsService, array $validated): void
    {
        $company          = $this->authUserCompany();
        $subCategoriesIds = $validated['subcategories_ids'];
        $categoryId = $validated['category_id'];

        foreach ($subCategoriesIds as $subCategoryId) {
            $existingDemand = Demand::where(['company_id' => $company->id, 'subcategory_id' => $subCategoryId])->first();

            if (is_null($existingDemand)) {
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
        }

        $existingSubcategoriesIds = $company->demands()->pluck('subcategory_id')->toArray();
        $subcategoriesIdsToDetach = array_diff($existingSubcategoriesIds, $subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $subcategoryId) {
            $category = Subcategory::find($subcategoryId)->category;
            if ($category->id !== $categoryId) {
                continue;
            }

            $demandToDelete = Demand::where(['company_id' => $company->id, 'subcategory_id' => $subcategoryId])->first();

            if (!is_null($demandToDelete)) {
                $this->delete($leadsService, $demandToDelete);
            }
        }

    }

    public function delete(LeadsServiceInterface $leadsService, Demand $demand): void
    {
        $leads = $demand->leads;
        $demand->delete();
        $leadsService->deleteOrphanedLeads($leads);
    }
}
