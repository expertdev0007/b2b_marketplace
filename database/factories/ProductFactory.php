<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);
        return [
            'seller_id' => User::factory(),
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'short_description' => fake()->sentence(),
            'sku' => 'SKU-' . fake()->unique()->numberBetween(1000, 9999),
            'price' => fake()->randomFloat(2, 10, 1000),
            'compare_price' => fake()->randomFloat(2, 1000, 2000),
            'stock_quantity' => fake()->numberBetween(0, 1000),
            'min_order_quantity' => 1,
            'unit' => 'piece',
            'status' => 'active',
            'is_featured' => fake()->boolean(20),
        ];
    }
}

