<?php

namespace App\Services\Subcategory;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Collection;

class SubcategoryService implements SubcategoryServiceInterface
{
    public function getByCategory(Category $category): Collection
    {
        return $category->products;
    }

    public function create(array $data): void
    {
        Subcategory::create($data);
    }

    public function update(int $id, array $data): void
    {
        $product = Subcategory::findOrFail($id);
        $product->update($data);
    }
}
