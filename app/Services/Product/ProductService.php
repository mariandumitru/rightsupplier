<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductService implements ProductServiceInterface
{
    public function getProductsByCategory(Category $category): Collection
    {
        return $category->products;
    }

    public function createProduct(array $data): void
    {
        Product::create($data);
    }

    public function updateProduct(int $id, array $data): void
    {
        $product = Product::findOrFail($id);
        $product->update($data);
    }
}
