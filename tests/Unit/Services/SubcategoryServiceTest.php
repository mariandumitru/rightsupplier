<?php

namespace Tests\Unit\Services;

use App\Models\Category;
use App\Models\Subcategory;
use App\Services\Subcategory\SubcategoryServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubcategoryServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SubcategoryServiceInterface $subcategoryService;

    public function setUp(): void
    {
        parent::setUp();
        $this->subcategoryService = $this->app->make(SubcategoryServiceInterface::class);
    }

    public function testCanRetrieveProductsByCategory()
    {
        $category = Category::factory()->create();
        $products = Subcategory::factory()->count(3)->create(['category_id' => $category->id]);

        $retrievedProducts = $this->subcategoryService->getByCategory($category);

        $this->assertEquals($products->pluck('id'), $retrievedProducts->pluck('id'));
    }

    public function testCanCreateProduct()
    {
        $data = [
            'name' => 'Sample Product',
            'description' => 'Product Description',
            'category_id' => Category::factory()->create()->id,
            'price' => 100.50
        ];

        $this->subcategoryService->create($data);

        $this->assertDatabaseHas('products', ['name' => 'Sample Product']);
    }

    public function testCanUpdateProduct()
    {
        $product = Subcategory::factory()->create(['name' => 'Old Name']);

        $updatedData = ['name' => 'New Name'];

        $this->subcategoryService->update($product, $updatedData);

        $this->assertDatabaseHas('products', ['name' => 'New Name']);
    }

    public function testCanDeleteProduct()
    {
        $product = Subcategory::factory()->create();

        $this->subcategoryService->deleteProduct($product);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
