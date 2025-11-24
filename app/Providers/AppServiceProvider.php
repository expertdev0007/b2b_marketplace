<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        
        // Share categories with all views
        View::composer('*', function ($view) {
            $view->with('mainCategories', Category::where('is_active', true)
                ->whereNull('parent_id')
                ->limit(10)
                ->get());
        });
    }
}
