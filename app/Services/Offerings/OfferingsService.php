<?php

namespace App\Services\Offerings;

use App\Jobs\CreateLeadFromOffering;
use App\Jobs\DeleteDetachedSubcategoriesAndOffering;
use App\Jobs\DeleteRemovedOfferings;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class OfferingsService implements OfferingsServiceInterface
{
    use AuthUser;

    public function __construct(private readonly LeadsServiceInterface $leadsService)
    {
    }

    public function createOffering(array $validated): void
    {
        try {
            $company          = Company::find($validated['company_id']);
            $subCategoriesIds = $validated['subcategories_ids'] ?? null;
            $categoryId       = $validated['category_id'];

            $existingSubcategoriesIds = $this->getExistingSubcategoriesIds($categoryId, $validated['company_id']);

            if (is_null($subCategoriesIds) && count($existingSubcategoriesIds) > 0) {
                DeleteRemovedOfferings::dispatch($existingSubcategoriesIds, $company->id);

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

                    CreateLeadFromOffering::dispatch($offering);
                }
            }

            $updatedExistingSubcategoriesIds = $company->offerings()->pluck('subcategory_id')->toArray();
            DeleteDetachedSubcategoriesAndOffering::dispatch(
                $updatedExistingSubcategoriesIds,
                $subCategoriesIds,
                $categoryId,
                $company->id
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function delete(Offering $offering): void
    {
        $demands = Demand::where('subcategory_id', $offering->subcategory_id)->get();

        foreach ($demands as $demand) {
            $this->leadsService->deleteDemandFromLeads($demand->id);
        }

        $offering->delete();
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

    private function getExistingSubcategoriesIds(int $categoryId, int $companyId): ?array
    {
        $existingSubcategoriesIds = Offering::whereHas('subcategory', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })->where('company_id', $companyId)->pluck('subcategory_id')->all();

        return count($existingSubcategoriesIds) > 0 ? $existingSubcategoriesIds : null;
    }
}
