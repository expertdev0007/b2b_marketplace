<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\BusinessProfile;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '1234567890',
            'status' => 'active',
        ]);

        // Create Customer
        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '1234567892',
            'status' => 'active',
        ]);

        BusinessProfile::create([
            'user_id' => $customer->id,
            'company_name' => 'XYZ Retail Store',
            'company_address' => '456 Market Road',
            'city' => 'Delhi',
            'state' => 'Delhi',
            'pincode' => '110001',
            'gst_number' => '07XYZAB5678G2H6',
            'pan_number' => 'XYZAB5678G',
            'verification_status' => 'verified',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'parent_id' => null],
            ['name' => 'Clothing', 'parent_id' => null],
            ['name' => 'Food & Beverages', 'parent_id' => null],
            ['name' => 'Home & Kitchen', 'parent_id' => null],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $subCategories = [
            ['name' => 'Mobile Phones', 'parent_id' => 1],
            ['name' => 'Laptops', 'parent_id' => 1],
            ['name' => 'Men\'s Wear', 'parent_id' => 2],
            ['name' => 'Women\'s Wear', 'parent_id' => 2],
        ];

        foreach ($subCategories as $subCat) {
            Category::create($subCat);
        }

        // Create Sample Products (Admin owned)
        for ($i = 1; $i <= 20; $i++) {
            Product::create([
                'seller_id' => $admin->id,
                'category_id' => rand(1, 4),
                'name' => "Product {$i}",
                'slug' => "product-{$i}",
                'description' => "This is a detailed description for Product {$i}",
                'short_description' => "Short description for Product {$i}",
                'sku' => "SKU-{$i}",
                'price' => rand(100, 10000),
                'compare_price' => rand(150, 12000),
                'stock_quantity' => rand(10, 100),
                'min_order_quantity' => rand(1, 5),
                'unit' => 'piece',
                'status' => 'active',
                'is_featured' => $i <= 5,
            ]);
        }
    }
}



