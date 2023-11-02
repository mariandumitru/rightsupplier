<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Collection;

interface ProductServiceInterface
{
    public function getProductsByCategory(Category $category): Collection;
    public function createProduct(array $data): void;
    public function updateProduct(int $id, array $data): void;
}
