<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_products()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertViewIs('products.index');
        $response->assertSee($product->name);
    }

    public function test_guest_can_view_single_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->get("/products/{$product->slug}");
        $response->assertStatus(200);
        $response->assertViewIs('products.show');
        $response->assertSee($product->name);
    }

    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $category = Category::factory()->create();
        $this->actingAs($admin);

        $response = $this->get('/admin/products/create');
        $response->assertStatus(200);
        $response->assertViewIs('admin.products.create');
    }

    public function test_admin_can_store_product()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $category = Category::factory()->create();
        $this->actingAs($admin);

        $productData = [
            'name' => 'Test Product',
            'category_id' => $category->id,
            'description' => 'Test Description',
            'sku' => 'TEST-001',
            'price' => 100.00,
            'stock_quantity' => 50,
            'min_order_quantity' => 1,
            'unit' => 'piece',
            'status' => 'active',
        ];

        $response = $this->post('/admin/products', $productData);
        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'sku' => 'TEST-001',
        ]);
    }

    public function test_customer_cannot_create_product()
    {
        $customer = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $this->actingAs($customer);

        $response = $this->get('/admin/products/create');
        $response->assertStatus(403);
    }

    public function test_admin_can_view_products_list()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->actingAs($admin);

        $response = $this->get('/admin/products');
        $response->assertStatus(200);
        $response->assertViewIs('admin.products.index');
        $response->assertSee($product->name);
    }

    public function test_admin_can_delete_product()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->actingAs($admin);

        $response = $this->delete("/admin/products/{$product->id}");
        $response->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}

