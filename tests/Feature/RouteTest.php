<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_route_works()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_products_index_route_works()
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
    }

    public function test_login_route_works()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_register_route_works()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_google_login_route_works()
    {
        $response = $this->get('/auth/google');
        // Should redirect to Google OAuth
        $response->assertStatus(302);
    }

    public function test_admin_routes_require_authentication()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_routes_require_admin_role()
    {
        $customer = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $this->actingAs($customer);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_cart_routes_require_authentication()
    {
        $response = $this->get('/cart');
        $response->assertRedirect('/login');
    }

    public function test_order_routes_require_authentication()
    {
        $response = $this->get('/orders');
        $response->assertRedirect('/login');
    }

    public function test_search_route_works()
    {
        $response = $this->get('/search?q=test');
        $response->assertStatus(200);
    }
}

