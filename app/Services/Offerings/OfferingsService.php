<?php

namespace App\Services\Offerings;

use App\Events\OfferingCreatedEvent;
use App\Models\Lead;
use App\Models\Offering;
use App\Models\Subcategory;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;

class OfferingsService implements OfferingsServiceInterface
{
    use AuthUser;

    public function createOffering(LeadsServiceInterface $leadsService, array $validated): void
    {
        $company          = $this->authUserCompany();
        $subCategoriesIds = $validated['subcategories_ids'];
        $categoryId = $validated['category_id'];

        foreach ($subCategoriesIds as $subCategoriesId) {
            $offering = Offering::firstOrCreate(
                [
                    'subcategory_id' => $subCategoriesId,
                    'company_id'     => $company->id,
                ]
            );

            event(new OfferingCreatedEvent($offering));
        }

        $existingSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();
        $subcategoriesIdsToDetach = array_diff($existingSubcategoriesIds, $subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $subcategoryId) {
            $category = Subcategory::find($subcategoryId)->category;
            if ($category->id !== $categoryId) {
                continue;
            }

            $this->delete($leadsService, $subcategoryId);
        }
    }

    public function delete(LeadsServiceInterface $leadsService, int $subCategoryId): void
    {
        $company = $this->authUserCompany();
        $company->offerings()->detach($subCategoryId);
        $orphanedLeads = Lead::whereHas('demand', function ($query) use ($subCategoryId) {
            $query->where('subcategory_id', $subCategoryId);
        })->where('company_id', $company->id)->get();

        $leadsService->deleteOrphanedLeads($orphanedLeads);
    }
}
