<?php

namespace App\Jobs;

use App\Models\Offering;
use App\Models\Subcategory;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteDetachedSubcategoriesAndOffering implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly LeadsServiceInterface $leadsService,
        private array                          $updatedExistingSubcategoriesIds,
        private array                          $subCategoriesIds,
        private int                            $categoryId,
        private int                            $companyId
    )
    {
    }

    public function handle(): void
    {
        $subcategoriesIdsToDetach = array_diff($this->updatedExistingSubcategoriesIds, $this->subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $key => $subcategoryId) {
            $category = Subcategory::find($subcategoryId)->category;
            if ((int) $category->id !== $this->categoryId) {
                continue;
            }

            $offering = Offering::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'company_id'     => $this->companyId,
                ]
            )->first();


            DeleteOfferings::dispatch($offering, $this->leadsService);
        }
    }
}
