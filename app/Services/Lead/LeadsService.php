<?php

namespace App\Services\Lead;

use App\Models\Company;
use App\Models\SupplierCategory;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class LeadsService implements LeadsServiceInterface
{
    use AuthUser;

    public function getLeads(array $offeredCategoryIds): Collection
    {
        return Company::whereHas('requestedCategories', function ($query) use ($offeredCategoryIds) {
            $query->whereIn('category_id', $offeredCategoryIds);
        })->get();
    }

    public function createOffering(array $validated): void
    {
        $companyId  = $this->authUserCompany()->id;
        $categories = $validated['categories'];

        foreach ($categories as $categoryId) {
            SupplierCategory::create(
                [
                    'category_id' => $categoryId,
                    'company_id'  => $companyId,
                ]
            );
        }
    }
}
