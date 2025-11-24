<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Address;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_orders()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $order = Order::factory()->create(['buyer_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get('/orders');
        $response->assertStatus(200);
        $response->assertViewIs('orders.index');
    }

    public function test_customer_can_view_single_order()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $order = Order::factory()->create(['buyer_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get("/orders/{$order->id}");
        $response->assertStatus(200);
        $response->assertViewIs('orders.show');
    }

    public function test_customer_can_checkout()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        $this->actingAs($user);

        $response = $this->get('/checkout');
        $response->assertStatus(200);
        $response->assertViewIs('orders.checkout');
    }

    public function test_admin_can_view_all_orders()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $order = Order::factory()->create();
        $this->actingAs($admin);

        $response = $this->get('/admin/orders');
        $response->assertStatus(200);
        $response->assertViewIs('admin.orders.index');
    }

    public function test_admin_can_update_order_status()
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $order = Order::factory()->create();
        $this->actingAs($admin);

        $response = $this->put("/admin/orders/{$order->id}/status", [
            'order_status' => 'shipped',
            'tracking_number' => 'TRACK123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => 'shipped',
            'tracking_number' => 'TRACK123',
        ]);
    }

    public function test_customer_cannot_update_order_status()
    {
        $customer = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $order = Order::factory()->create(['buyer_id' => $customer->id]);
        $this->actingAs($customer);

        $response = $this->put("/admin/orders/{$order->id}/status", [
            'order_status' => 'shipped',
        ]);

        $response->assertStatus(403);
    }
}

