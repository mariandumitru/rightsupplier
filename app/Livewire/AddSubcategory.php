<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Services\Subcategory\SubcategoryServiceInterface;

class AddSubcategory extends Component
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

    public function addSubcategory(SubcategoryServiceInterface $productService): void
    {
        $validatedData = $this->validate([
                                             'name' => 'required|string|max:255',
                                             'description' => 'nullable|string',
                                             'price' => 'required|numeric|min:0',
                                             'categoryId' => 'nullable|exists:categories,id',
                                         ]);

        $productService->createOfferOrDemand($validatedData);

        session()->flash('message', 'Subcategory added successfully!');
    }

    public function render()
    {
        return view('livewire.add-subcategory');
    }
}
