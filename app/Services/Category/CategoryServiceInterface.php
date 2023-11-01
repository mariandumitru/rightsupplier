<?php

namespace App\Services\Category;

use Illuminate\Support\Collection;

interface CategoryServiceInterface
{
    public function getAllCategories(): Collection;
}
