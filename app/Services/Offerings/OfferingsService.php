<?php

namespace App\Services\Offerings;

use App\Jobs\CreateLeadFromOffering;
use App\Jobs\DeleteDetachedSubcategoriesAndOffering;
use App\Jobs\DeleteDetachedTempOffering;
use App\Jobs\DeleteRemovedOfferings;
use App\Jobs\DeleteRemovedTempOfferings;
use App\Jobs\DeleteTempOfferings;
use App\Jobs\SendAddDemandNotification;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\TempOffering;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Session;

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

            $this->bulkCreateOffering($subCategoriesIds, $validated['company_id']);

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

    public function createOfferingsFromTemp(int $companyId): void
    {
        $tempSubcategoriesIds = $this->getTempOfferingSubcategoryIds();
        DeleteTempOfferings::dispatch();

        Session::remove(OfferingsServiceInterface::TEMP_OFFERING_SESSION_KEY);

        $this->bulkCreateOffering($tempSubcategoriesIds, $companyId);

    }

    public function createTempOffering(array $validated): void
    {
        $categoryId                = $validated['category_id'];
        $existingOfferings         = $this->getExistingTempOfferingSubcategoryIds($categoryId);
        $validatedSubCategoriesIds = $validated['subcategories_ids'] ?? null;
        $uuid                      = Session::get(self::TEMP_OFFERING_SESSION_KEY);

        if (empty($validatedSubCategoriesIds) && count($existingOfferings) > 0) {
            DeleteRemovedTempOfferings::dispatch($existingOfferings, $uuid);

            return;
        }

        foreach ($validatedSubCategoriesIds as $subcategoryId) {
            $tempOffering = TempOffering::where(['uuid' => $uuid, 'subcategory_id' => $subcategoryId])->first();

            if (is_null($tempOffering)) {
                TempOffering::create(
                    [
                        'category_id'    => $categoryId,
                        'subcategory_id' => $subcategoryId,
                        'uuid'           => $uuid,
                    ]
                );
            }
        }

        $newTempOfferings = $this->getExistingTempOfferingSubcategoryIds($categoryId);

        DeleteDetachedTempOffering::dispatch(
            existingSubcategoriesIds: $newTempOfferings,
            subCategoriesIds:         $validatedSubCategoriesIds,
            uuid:                     $uuid
        );
    }

    public function delete(Offering $offering): void
    {
        $demands = Demand::where('subcategory_id', $offering->subcategory_id)->get();

        $demands->chunk(10)->each(function ($chunk) {
            foreach ($chunk as $demand) {
                $this->leadsService->deleteDemandFromLeads($demand->id);
            }
        });

        $offering->delete();
    }

    public function getOfferingsGroupedByCategory(): LengthAwarePaginator
    {
        $offerings = $this->authUserCompany()
                          ->offerings()
                          ->with('subcategory.category')
                          ->get();

        $grouped = $offerings->mapToGroups(function ($offering) {
            $categoryId = $offering->subcategory->category->id;

            return [$categoryId => $offering];
        });

        $page    = request()->get('page', 1);
        $perPage = 5;

        $sliced = $grouped->slice(($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator(
            $sliced,
            $grouped->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function getTmpOfferingsGroupedByCategory(): LengthAwarePaginator
    {
        $offerings = $this->getTempOfferings();
        $grouped   = $offerings->mapToGroups(function ($offering) {
            $categoryId = $offering->subcategory->category->id;

            return [$categoryId => $offering];
        });

        $page    = request()->get('page', 1);
        $perPage = 5;

        $sliced = $grouped->slice(($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator(
            $sliced,
            $grouped->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

    }


    public function getExistingTempOfferingSubcategoryIds(int $categoryId): array
    {
        return TempOffering::where(
            [
                'uuid'        => Session::get(self::TEMP_OFFERING_SESSION_KEY),
                'category_id' => $categoryId,
            ]

        )->pluck('subcategory_id')->toArray();
    }

    public function getTempOfferingSubcategoryIds(): array
    {
        return TempOffering::where('uuid', Session::get(self::TEMP_OFFERING_SESSION_KEY))->pluck('subcategory_id')->toArray();
    }

    public function getTempOfferings(): Collection
    {
        return TempOffering::where('uuid', Session::get(self::TEMP_OFFERING_SESSION_KEY))
                           ->with('subcategory.category')
                           ->get();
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

    private function bulkCreateOffering(array $subCategoriesIds, int $companyId): void
    {
        foreach ($subCategoriesIds as $subcategoryId) {
            $offering = $this->getOfferingBySubcategory($subcategoryId, $companyId);

            if (is_null($offering)) {
                $offering = Offering::create(
                    [
                        'subcategory_id' => $subcategoryId,
                        'company_id'     => $companyId,
                    ]
                );

                CreateLeadFromOffering::dispatch($offering);
            }
        }
    }

    private function getExistingSubcategoriesIds(int $categoryId, int $companyId): ?array
    {
        $existingSubcategoriesIds = Offering::whereHas('subcategory', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })->where('company_id', $companyId)->pluck('subcategory_id')->all();

        return count($existingSubcategoriesIds) > 0 ? $existingSubcategoriesIds : null;
    }
}
