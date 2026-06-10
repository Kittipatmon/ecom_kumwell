<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RefactoredControllersTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_place_order_via_controller(): void
    {
        // 1. Arrange: Seed a category and a product
        $category = Category::create([
            'name' => 'Bathroom',
            'slug' => 'bathroom',
        ]);

        $product = Product::create([
            'name' => 'Premium Faucet',
            'price' => 1200.00,
            'stock' => 10,
            'category_id' => $category->id,
        ]);

        // 2. Act: Send POST request to /orders
        $payload = [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '0812345678',
            'shipping_address' => '123 Luxury Ave, Bangkok',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ]
            ]
        ];

        $response = $this->postJson(route('orders.store'), $payload);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('message', 'สั่งซื้อสินค้าสำเร็จ');
        
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        // Stock should decrease by 2
        $this->assertEquals(8, $product->fresh()->stock);
    }

    public function test_can_create_product_via_controller(): void
    {
        Storage::fake('public');

        // 1. Arrange: Category string will be mapped to a Category record
        $payload = [
            'name' => 'Sleek Smart Mirror',
            'description' => 'A luxury smart mirror with fog clearance.',
            'price' => 15000.00,
            'stock' => 5,
            'category' => 'Bathroom Accessories',
            'image' => UploadedFile::fake()->image('mirror.jpg')
        ];

        // 2. Act: Send POST request to /admin/products
        $response = $this->postJson(route('admin.products.store'), $payload);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('message', 'เพิ่มสินค้าสำเร็จ');

        $this->assertDatabaseHas('categories', [
            'name' => 'Bathroom Accessories',
            'slug' => 'bathroom-accessories',
        ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Sleek Smart Mirror',
            'price' => 15000.00,
            'stock' => 5,
        ]);

        $newProduct = Product::where('name', 'Sleek Smart Mirror')->first();
        $this->assertNotNull($newProduct->image_path);
        
        // Assert image exists in fake storage
        $storedFilename = basename($newProduct->image_path);
        Storage::disk('public')->assertExists('products/' . $storedFilename);
    }
}
