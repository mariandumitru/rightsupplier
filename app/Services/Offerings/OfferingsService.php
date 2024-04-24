<?php

namespace App\Services\Offerings;

use App\Events\OfferingCreatedEvent;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Offering;
use App\Models\Subcategory;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class OfferingsService implements OfferingsServiceInterface
{
    use AuthUser;

    public function createOffering(LeadsServiceInterface $leadsService, array $validated): void
    {
        $company          = Company::find($validated['company_id']);
        $subCategoriesIds = $validated['subcategories_ids'] ?? null;
        $categoryId       = $validated['category_id'];

        $existingSubcategoriesIds = Offering::whereHas('subcategory', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })->where('company_id', $company->id)->pluck('subcategory_id')->toArray();

        if (is_null($subCategoriesIds) && count($existingSubcategoriesIds) > 0) {
            foreach ($existingSubcategoriesIds as $subcategoryId) {
                $offering = $this->getOfferingBySubcategory($subcategoryId, $company->id);

                $this->delete($leadsService, $offering);
            }

            return;
        }

        foreach ($subCategoriesIds as $subcategoryId) {
            $offering = $this->getOfferingBySubcategory($subcategoryId, $company->id);

            if (is_null($offering)) {
                $offering = Offering::create(
                    [
                        'subcategory_id' => $subcategoryId,
                        'company_id'     => $company->id,
                    ]
                );

                event(new OfferingCreatedEvent($offering));
            }
        }

        $updatedExistingSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();
        $subcategoriesIdsToDetach        = array_diff($updatedExistingSubcategoriesIds, $subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $key => $subcategoryId) {
            $category = Subcategory::find($subcategoryId)->category;
            if ((int) $category->id !== (int) $categoryId) {
                continue;
            }

            $offering = $this->getOfferingBySubcategory($subcategoryId, $company->id);


            $this->delete($leadsService, $offering);
        }
    }

    public function delete(LeadsServiceInterface $leadsService, Offering $offering): void
    {
        $company       = $this->authUserCompany();
        $subCategoryId = $offering->subcategory_id;
        $orphanedLeads = Lead::whereHas('demand', function ($query) use ($subCategoryId) {
            $query->where('subcategory_id', $subCategoryId);
        })->where('company_id', $company->id)->get();

        $offering->delete();
        $leadsService->deleteDemandFromLeads($orphanedLeads);
    }

    public function getOfferingsGroupedByCategory(): Collection
    {
        $company = $this->authUserCompany();

        return $company->offerings
            ->mapToGroups(function ($offering) {
                $categoryId = $offering->subcategory->category->id;

                return [$categoryId => $offering];
            });
    }

    private function getOfferingBySubcategory(int $subcategoryId, int $companyId): ?Offering
    {
        return Offering::where(
            [
                'subcategory_id' => $subcategoryId,
                'company_id'     => $companyId,
            ]
        )->first();
    }
}
