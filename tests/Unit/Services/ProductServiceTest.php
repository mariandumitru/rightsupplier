<?php

namespace Tests\Unit\Services;

use App\Models\Category;
use App\Models\Product;
use App\Services\Product\ProductServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ProductServiceInterface $productService;

    public function setUp(): void
    {
        parent::setUp();
        $this->productService = $this->app->make(ProductServiceInterface::class);
    }

    public function testCanRetrieveProductsByCategory()
    {
        $category = Category::factory()->create();
        $products = Product::factory()->count(3)->create(['category_id' => $category->id]);

        $retrievedProducts = $this->productService->getProductsByCategory($category);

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

        $this->productService->createProduct($data);

        $this->assertDatabaseHas('products', ['name' => 'Sample Product']);
    }

    public function testCanUpdateProduct()
    {
        $product = Product::factory()->create(['name' => 'Old Name']);

        $updatedData = ['name' => 'New Name'];

        $this->productService->updateProduct($product, $updatedData);

        $this->assertDatabaseHas('products', ['name' => 'New Name']);
    }

    public function testCanDeleteProduct()
    {
        $product = Product::factory()->create();

        $this->productService->deleteProduct($product);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
