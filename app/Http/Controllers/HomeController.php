<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function($query) {
                $query->where('is_active', true);
            }])
            ->limit(6)
            ->get();
        

        $featuredProducts = Product::with(['category', 'seller.businessProfile'])
            ->where('is_featured', true)
            ->where('status', 'active')
            ->limit(8)
            ->get();

        $latestProducts = Product::with(['category', 'seller.businessProfile'])
            ->where('status', 'active')
            ->latest()
            ->limit(8)
            ->get();

        $banners = Banner::where('is_active', true)
            ->where(function($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', now());
            })
            ->where(function($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now());
            })
            ->orderBy('sort_order')
            ->get();

        // Get products by category for each main category
        $categoryProducts = [];
        foreach ($categories as $category) {
            $categoryProducts[$category->id] = Product::with(['seller.businessProfile'])
                ->where('category_id', $category->id)
                ->where('status', 'active')
                ->limit(4)
                ->get();
        }

        return view('welcome', compact('categories', 'featuredProducts', 'latestProducts', 'banners', 'categoryProducts'));
    }
}

