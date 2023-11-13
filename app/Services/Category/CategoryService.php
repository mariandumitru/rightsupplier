<?php

namespace App\Services\Category;

use App\Models\SupplierCategory;
use App\Traits\AuthUser;

class CategoryService implements CategoryServiceInterface
{
    use AuthUser;
    public function assignToSupplier(array $validated): void
    {
        $companyId = $this->authUserCompany()->id;
        $categories = $validated['categories'];

        foreach($categories as $categoryId) {
            SupplierCategory::create(
                [
                    'category_id' => $categoryId,
                    'company_id' => $companyId,
                ]
            );
        }
    }
}
