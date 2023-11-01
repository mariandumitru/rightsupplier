<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Services\Product\ProductServiceInterface;

class AddProduct extends Component
{
    public string $name = '';
    public string $description = '';
    public float $price;
    public ?int $categoryId = null;
    public $categories;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function addProduct(ProductServiceInterface $productService)
    {
        $validatedData = $this->validate([
                                             'name' => 'required|string|max:255',
                                             'description' => 'nullable|string',
                                             'price' => 'required|numeric|min:0',
                                             'categoryId' => 'nullable|exists:categories,id',
                                         ]);

        $productService->createProduct($validatedData);

        session()->flash('message', 'Product added successfully!');
    }

    public function render()
    {
        return view('livewire.products.add-product');
    }
}
