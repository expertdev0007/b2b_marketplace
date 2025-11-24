<?php

/**
 * Admin Pages Verification Script
 * Run this to check if all admin pages are properly configured
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Admin Pages Verification ===\n\n";

$pages = [
    'Dashboard' => ['route' => 'admin.dashboard', 'view' => 'admin.dashboard'],
    'Orders List' => ['route' => 'admin.orders.index', 'view' => 'admin.orders.index'],
    'Order Detail' => ['route' => 'admin.orders.show', 'view' => 'admin.orders.show'],
    'Products List' => ['route' => 'admin.products.index', 'view' => 'admin.products.index'],
    'Create Product' => ['route' => 'admin.products.create', 'view' => 'admin.products.create'],
    'Edit Product' => ['route' => 'admin.products.edit', 'view' => 'admin.products.edit'],
    'Categories List' => ['route' => 'admin.categories.index', 'view' => 'admin.categories.index'],
    'Create Category' => ['route' => 'admin.categories.create', 'view' => 'admin.categories.create'],
    'Edit Category' => ['route' => 'admin.categories.edit', 'view' => 'admin.categories.edit'],
    'Customers List' => ['route' => 'admin.customers.index', 'view' => 'admin.customers.index'],
    'Customer Detail' => ['route' => 'admin.customers.show', 'view' => 'admin.customers.show'],
    'Pages List' => ['route' => 'admin.pages.index', 'view' => 'admin.pages.index'],
    'Create Page' => ['route' => 'admin.pages.create', 'view' => 'admin.pages.create'],
    'Edit Page' => ['route' => 'admin.pages.edit', 'view' => 'admin.pages.edit'],
    'Sales Report' => ['route' => 'admin.reporting.sales', 'view' => 'admin.reporting.sales'],
    'Customers Report' => ['route' => 'admin.reporting.customers', 'view' => 'admin.reporting.customers'],
    'Products Report' => ['route' => 'admin.reporting.products', 'view' => 'admin.reporting.products'],
    'Locales List' => ['route' => 'admin.settings.locales.index', 'view' => 'admin.settings.locales.index'],
    'Create Locale' => ['route' => 'admin.settings.locales.create', 'view' => 'admin.settings.locales.create'],
    'Edit Locale' => ['route' => 'admin.settings.locales.edit', 'view' => 'admin.settings.locales.edit'],
    'Catalog Rules' => ['route' => 'admin.marketing.promotions.catalog-rules.index', 'view' => 'admin.marketing.promotions.catalog-rules.index'],
    'Create Catalog Rule' => ['route' => 'admin.marketing.promotions.catalog-rules.create', 'view' => 'admin.marketing.promotions.catalog-rules.create'],
];

$passed = 0;
$failed = 0;

foreach ($pages as $pageName => $config) {
    $routeExists = Route::has($config['route']);
    $viewExists = view()->exists($config['view']);
    
    if ($routeExists && $viewExists) {
        echo "✅ {$pageName}: Route and View exist\n";
        $passed++;
    } else {
        echo "❌ {$pageName}: ";
        if (!$routeExists) echo "Route missing ";
        if (!$viewExists) echo "View missing ";
        echo "\n";
        $failed++;
    }
}

echo "\n=== Summary ===\n";
echo "Passed: {$passed}\n";
echo "Failed: {$failed}\n";
echo "Total: " . count($pages) . "\n";

if ($failed === 0) {
    echo "\n✅ All admin pages are properly configured!\n";
    exit(0);
} else {
    echo "\n❌ Some pages need attention.\n";
    exit(1);
}

