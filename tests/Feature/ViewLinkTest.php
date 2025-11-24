<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_all_links()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('B2B Marketplace');
        $response->assertSee('Products');
        $response->assertSee('Login');
        $response->assertSee('Register');
    }

    public function test_product_listing_page_works()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    public function test_product_detail_page_works()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        
        $response = $this->get("/products/{$product->slug}");
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->description);
    }

    public function test_admin_dashboard_has_navigation_links()
    {
        $admin = User::factory()->admin()->create(['status' => 'active']);
        $this->actingAs($admin);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Orders');
        $response->assertSee('Products');
        $response->assertSee('Customers');
    }

    public function test_customer_dashboard_works()
    {
        $customer = User::factory()->customer()->create(['status' => 'active']);
        $this->actingAs($customer);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Customer Dashboard');
    }

    public function test_cart_page_requires_authentication()
    {
        $response = $this->get('/cart');
        $response->assertRedirect('/login');
    }

    public function test_orders_page_requires_authentication()
    {
        $response = $this->get('/orders');
        $response->assertRedirect('/login');
    }
}

