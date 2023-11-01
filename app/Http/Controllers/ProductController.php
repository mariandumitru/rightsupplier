<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\Product\ProductServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(ProductServiceInterface $productService, ?int $categoryId = null): View
    {
        $products = $productService->getProductsByCategory($categoryId);

        return view('products.index', compact('products'));
    }

    public function store(StoreProductRequest $request, ProductServiceInterface $productService): RedirectResponse
    {
        $productService->createProduct($request->validated());

        return redirect()->route('products.index');
    }

    public function update(UpdateProductRequest $request, ProductServiceInterface $productService, int $id): RedirectResponse
    {
        $productService->updateProduct($id, $request->validated());

        return redirect()->route('products.index');
    }
}
