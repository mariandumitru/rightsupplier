<?php

namespace App\Livewire;

use App\Models\CategoryProduct;
use App\Models\CategoryService;
use Livewire\Component;

class CategoryCard extends Component
{
    public $category;
    public $isProductCategory; // This will determine whether the category is for products or services

    protected $listeners = ['handleCategoryClick' => 'handleClick'];

    public function mount($category, $isProductCategory)
    {
        $this->category = $category;
        $this->isProductCategory = $isProductCategory;
    }

    public function handleClick()
    {
        if ($this->isProductCategory) {
            CategoryProduct::create([
                                        'category_id' => $this->category->id,
                                        'product_id' => auth()->user()->id
                                    ]);
        } else {
            CategoryService::create([
                                        'category_id' => $this->category->id,
                                        'service_id' => auth()->user()->id
                                    ]);
        }

        // Provide feedback or any action needed after insertion
        session()->flash('message', 'Category selected successfully!');
    }

    public function render()
    {
        return view('livewire.category-card');
    }
}
