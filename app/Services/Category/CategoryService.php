<?php

namespace App\Services\Category;

use App\Events\BuyerRequestsAdded;
use App\Models\BuyerCategory;
use App\Models\Company;
use App\Models\SupplierCategory;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class CategoryService implements CategoryServiceInterface
{
    use AuthUser;

    public function assignToSupplier(array $validated): void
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

    public function assignToBuyer(array $validated): void
    {
        $companyId  = $this->authUserCompany()->id;
        $categoryId = $validated['category_id'];
        $data = array_merge(['company_id' => $companyId], $validated);
        $need = BuyerCategory::create($data);

        if ($need instanceof BuyerCategory) {
            event(new BuyerRequestsAdded($categoryId));
        } else {
            throw new \Exception(sprintf('Unable to assign category with id #%d to buyer with id #%d', $categoryId, $companyId));
        }
    }

    public function getOpportunities(array $offeredCategoryIds): Collection
    {
        return Company::whereHas('requestedCategories', function ($query) use ($offeredCategoryIds) {
            $query->whereIn('category_id', $offeredCategoryIds);
        })->get();
    }
}
