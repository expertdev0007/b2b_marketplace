<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - B2B Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --admin-sidebar-bg: #1f2937;
            --admin-sidebar-active: #3b82f6;
            --admin-header-bg: #ffffff;
            --admin-content-bg: #f9fafb;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--admin-content-bg);
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: var(--admin-sidebar-bg);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s;
        }
        
        .admin-sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .admin-sidebar-header .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .admin-sidebar-nav {
            padding: 20px 0;
        }
        
        .admin-nav-item {
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .admin-nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .admin-nav-item.active {
            background: rgba(59, 130, 246, 0.2);
            color: white;
            border-left-color: var(--admin-sidebar-active);
        }
        
        .admin-nav-item i {
            width: 20px;
            text-align: center;
        }
        
        .admin-nav-submenu {
            padding-left: 20px;
            background: rgba(0, 0, 0, 0.2);
        }
        
        .admin-nav-submenu .admin-nav-item {
            padding-left: 50px;
            font-size: 0.9rem;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 260px;
            min-height: 100vh;
        }
        
        /* Header */
        .admin-header {
            background: var(--admin-header-bg);
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .admin-header-search {
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
        }
        
        .admin-header-search input {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 8px 15px;
            width: 100%;
        }
        
        .admin-header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-header-icon {
            font-size: 1.2rem;
            color: #6b7280;
            cursor: pointer;
            position: relative;
        }
        
        .admin-header-icon:hover {
            color: #374151;
        }
        
        .admin-header-icon .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .admin-user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--admin-sidebar-active);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
        }
        
        /* Content Area */
        .admin-content {
            padding: 30px;
        }
        
        .admin-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .admin-card-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-card-body {
            padding: 20px;
        }
        
        .admin-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
            font-weight: 600;
            color: #374151;
            padding: 12px;
        }
        
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
        }
        
        .btn-primary {
            background: var(--admin-sidebar-active);
            border: none;
        }
        
        .btn-primary:hover {
            background: #2563eb;
        }
        
        .badge {
            padding: 4px 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="logo">
                    <i class="bi bi-shop"></i> B2B Admin
                </a>
            </div>
            <nav class="admin-sidebar-nav">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>Sales</span>
                    </div>
                    <a href="<?php echo e(route('admin.orders.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                        <i class="bi bi-list-ul"></i>
                        <span>Orders</span>
                    </a>
                    <a href="#" class="admin-nav-item">
                        <i class="bi bi-truck"></i>
                        <span>Shipments</span>
                    </a>
                    <a href="#" class="admin-nav-item">
                        <i class="bi bi-receipt"></i>
                        <span>Invoices</span>
                    </a>
                </div>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>Catalog</span>
                    </div>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
                        <i class="bi bi-box"></i>
                        <span>Products</span>
                    </a>
                    <a href="<?php echo e(route('admin.categories.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                        <i class="bi bi-folder"></i>
                        <span>Categories</span>
                    </a>
                </div>
                
                <a href="<?php echo e(route('admin.customers.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>CMS</span>
                    </div>
                    <a href="<?php echo e(route('admin.pages.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.pages.*') ? 'active' : ''); ?>">
                        <i class="bi bi-file-text"></i>
                        <span>Pages</span>
                    </a>
                </div>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>Marketing</span>
                    </div>
                    <a href="<?php echo e(route('admin.marketing.promotions.catalog-rules.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.marketing.*') ? 'active' : ''); ?>">
                        <i class="bi bi-tag"></i>
                        <span>Promotions</span>
                    </a>
                </div>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>Reporting</span>
                    </div>
                    <a href="<?php echo e(route('admin.reporting.sales')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.reporting.*') ? 'active' : ''); ?>">
                        <i class="bi bi-graph-up"></i>
                        <span>Sales</span>
                    </a>
                    <a href="<?php echo e(route('admin.reporting.customers')); ?>" class="admin-nav-item">
                        <i class="bi bi-people"></i>
                        <span>Customers</span>
                    </a>
                    <a href="<?php echo e(route('admin.reporting.products')); ?>" class="admin-nav-item">
                        <i class="bi bi-box"></i>
                        <span>Products</span>
                    </a>
                </div>
                
                <div class="admin-nav-submenu">
                    <div class="admin-nav-item" style="color: rgba(255, 255, 255, 0.6); font-weight: 600; cursor: default;">
                        <span>Settings</span>
                    </div>
                    <a href="<?php echo e(route('admin.settings.locales.index')); ?>" class="admin-nav-item <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
                        <i class="bi bi-globe"></i>
                        <span>Locales</span>
                    </a>
                </a>
                
                <a href="<?php echo e(route('home')); ?>" class="admin-nav-item" target="_blank">
                    <i class="bi bi-arrow-left"></i>
                    <span>Back to Store</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <!-- Header -->
            <header class="admin-header">
                <button class="btn btn-sm d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="admin-header-search">
                    <input type="text" placeholder="Mega Search" class="form-control">
                </div>
                
                <div class="admin-header-actions">
                    <div class="admin-header-icon" title="Dark Mode">
                        <i class="bi bi-moon"></i>
                    </div>
                    <div class="admin-header-icon" title="Notifications">
                        <i class="bi bi-bell"></i>
                        <span class="badge">33</span>
                    </div>
                    <div class="dropdown">
                        <div class="admin-user-avatar" data-bs-toggle="dropdown">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><?php echo e(auth()->user()->name); ?></h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i> User Dashboard</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <div class="admin-content">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('show');
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/layouts/admin.blade.php ENDPATH**/ ?>