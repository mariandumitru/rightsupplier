<?php

namespace App\Services\Category;

use App\Models\BuyerCategory;
use Illuminate\Support\Collection;

interface CategoryServiceInterface
{
    public function createDemand(array $validated): BuyerCategory;
}
