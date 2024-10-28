<?php

namespace App\Services\Subcategory;

use App\Models\Subcategory;

interface SubcategoryServiceInterface
{
    public function createOfferOrDemand(array $validated, int $subcategoryId): void;
    public function createSubcategory(array $validated): Subcategory;
    public function update(int $id, array $data): void;
}
