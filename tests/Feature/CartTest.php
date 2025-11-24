<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_product_to_cart()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'stock_quantity' => 100,
            'min_order_quantity' => 1,
            'status' => 'active',
        ]);
        $this->actingAs($user);

        $response = $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_user_can_view_cart()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        $this->actingAs($user);

        $response = $this->get('/cart');
        $response->assertStatus(200);
        $response->assertViewIs('cart.index');
    }

    public function test_user_can_get_cart_data_via_ajax()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100.00,
        ]);
        $this->actingAs($user);

        $response = $this->get('/cart/data');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'items',
            'count',
            'total',
        ]);
    }

    public function test_user_can_update_cart_item()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $cart = Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $this->actingAs($user);

        $response = $this->put("/cart/{$cart->id}", [
            'quantity' => 3,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('carts', [
            'id' => $cart->id,
            'quantity' => 3,
        ]);
    }

    public function test_user_can_remove_item_from_cart()
    {
        $user = User::factory()->create(['role' => 'customer', 'status' => 'active']);
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $cart = Cart::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
        $this->actingAs($user);

        $response = $this->delete("/cart/{$cart->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_unauthenticated_user_cannot_access_cart()
    {
        $response = $this->get('/cart');
        $response->assertRedirect('/login');
    }
}

