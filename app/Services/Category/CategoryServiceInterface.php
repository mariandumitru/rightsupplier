<?php

namespace App\Services\Category;

use Illuminate\Support\Collection;

interface CategoryServiceInterface
{
    public function assignToSupplier(array $validated): void;

    public function createDemand(array $validated): void;

    public function getOpportunities(array $offeredCategoryIds): Collection;
}
