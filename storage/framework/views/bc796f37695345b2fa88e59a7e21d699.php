<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'B2B eCommerce Platform'); ?></title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-color: #1f2937;
            --light-bg: #f9fafb;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--light-bg);
            padding-top: 140px;
        }
        
        /* Top Promotional Bar */
        .top-bar {
            background: #1e40af;
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }
        
        .top-bar a {
            color: white;
            text-decoration: underline;
        }
        
        /* Main Header */
        .main-header {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .header-top {
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 0;
        }
        
        .header-top select {
            border: none;
            background: transparent;
            font-size: 14px;
            padding: 5px;
        }
        
        .navbar {
            background: white;
            padding: 15px 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-color) !important;
        }
        
        .nav-link {
            color: #374151 !important;
            font-weight: 500;
            padding: 10px 15px !important;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .search-box {
            border: 2px solid #e5e7eb;
            border-radius: 25px;
            padding: 10px 20px;
            width: 100%;
            max-width: 500px;
        }
        
        .search-box:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }
        
        .header-icon {
            font-size: 1.5rem;
            color: #374151;
            position: relative;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .header-icon:hover {
            color: var(--primary-color);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Cart Slide-in Popup */
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .cart-overlay.show {
            display: block;
            opacity: 1;
        }
        
        .cart-popup {
            position: fixed;
            top: 0;
            right: -450px;
            width: 450px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.2);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: right 0.3s ease;
            overflow-y: auto;
        }
        
        .cart-popup.show {
            right: 0;
        }
        
        .cart-popup-header {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f9fafb;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .cart-popup-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .cart-popup-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .cart-popup-close:hover {
            color: #000;
        }
        
        .cart-popup-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }
        
        .cart-popup-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
            gap: 15px;
        }
        
        .cart-popup-item:last-child {
            border-bottom: none;
        }
        
        .cart-popup-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        
        .cart-popup-item-details {
            flex: 1;
            min-width: 0;
        }
        
        .cart-popup-item-name {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
            color: #1f2937;
        }
        
        .cart-popup-item-price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .cart-quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        
        .cart-quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            color: #6b7280;
        }
        
        .cart-quantity-btn:hover {
            background: #f3f4f6;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .cart-quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-weight: 600;
        }
        
        .cart-popup-item-remove {
            color: var(--danger-color);
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        
        .cart-popup-item-remove:hover {
            text-decoration: underline;
        }
        
        .cart-popup-footer {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            position: sticky;
            bottom: 0;
        }
        
        .cart-popup-subtotal {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .cart-popup-subtotal-label {
            font-weight: 600;
        }
        
        .cart-popup-subtotal-amount {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 20px;
        }
        
        .cart-popup-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .cart-empty {
            text-align: center;
            padding: 60px 20px;
        }
        
        .cart-empty i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 20px;
        }
        
        .cart-empty p {
            color: #6b7280;
            font-size: 16px;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }
        
        .product-card {
            overflow: hidden;
        }
        
        .product-card img {
            transition: transform 0.5s;
        }
        
        .product-card:hover img {
            transform: scale(1.1);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }
        
        .stats-card {
            background: white;
            border-left: 4px solid var(--primary-color);
        }
        
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
            border-radius: 0 0 30px 30px;
        }
        
        .carousel-item {
            border-radius: 0 0 30px 30px;
            overflow: hidden;
        }
        
        .carousel-item img {
            filter: brightness(0.7);
        }
        
        .carousel-caption {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
        }
        
        .carousel-control-prev {
            left: 20px;
        }
        
        .carousel-control-next {
            right: 20px;
        }
        
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.5);
        }
        
        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid white;
        }
        
        .carousel-indicators .active {
            background-color: white;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-radius: 10px;
            margin-top: 10px;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Top Promotional Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <select class="text-white" style="background: transparent; border: none;">
                        <option value="usd">$ USD</option>
                        <option value="inr">₹ INR</option>
                        <option value="eur">€ EUR</option>
                    </select>
                </div>
                <div class="col-md-6 text-center">
                    <span>Get UPTO 40% OFF on your 1st order <a href="<?php echo e(route('products.index')); ?>">SHOP NOW</a></span>
                </div>
                <div class="col-md-3 text-end">
                    <select class="text-white" style="background: transparent; border: none;">
                        <option value="en">🇺🇸 English</option>
                        <option value="hi">🇮🇳 Hindi</option>
                        <option value="es">🇪🇸 Spanish</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="main-header">
        <div class="header-top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">Welcome to B2B Marketplace</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('dashboard')); ?>" class="text-decoration-none text-dark me-3">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="text-decoration-none text-dark me-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="<?php echo e(route('register')); ?>" class="text-decoration-none text-dark">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                    <i class="bi bi-shop"></i> B2B Marketplace
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-list"></i> ALL CATEGORIES
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="categoriesDropdown">
                                <?php if(isset($mainCategories)): ?>
                                    <?php $__currentLoopData = $mainCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <a class="dropdown-item" href="<?php echo e(route('products.index', ['category' => $category->id])); ?>">
                                                <?php echo e($category->name); ?>

                                            </a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <?php if(isset($mainCategories)): ?>
                            <?php $__currentLoopData = $mainCategories->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('products.index', ['category' => $category->id])); ?>">
                                        <?php echo e(strtoupper($category->name)); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- Search Bar -->
                    <form action="<?php echo e(route('products.index')); ?>" method="GET" class="d-flex me-3" style="flex: 1; max-width: 500px;">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control search-box" placeholder="Search products here..." value="<?php echo e(request('search')); ?>">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                    
                    <!-- Header Icons -->
                    <div class="d-flex align-items-center gap-3">
                        <?php if(auth()->guard()->check()): ?>
                            <!-- Compare Icon -->
                            <div class="header-icon" title="Compare">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            
                            <!-- Cart Icon with Popup -->
                            <div class="position-relative">
                                <div class="header-icon" id="cartIcon" title="Shopping Cart">
                                    <i class="bi bi-bag"></i>
                                    <span class="cart-badge" id="cartBadge">0</span>
                                </div>
                            </div>
                            
                            <!-- Cart Overlay -->
                            <div class="cart-overlay" id="cartOverlay"></div>
                            
                            <!-- Cart Slide-in Popup -->
                            <div class="cart-popup" id="cartPopup">
                                <div class="cart-popup-header">
                                    <h5><i class="bi bi-bag"></i> Shopping Cart (<span id="cartCount">0</span>)</h5>
                                    <button class="cart-popup-close" id="cartClose">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <div class="cart-popup-body" id="cartPopupBody">
                                    <div class="cart-empty">
                                        <i class="bi bi-cart-x"></i>
                                        <p>Your cart is empty</p>
                                    </div>
                                </div>
                                <div class="cart-popup-footer">
                                    <div class="cart-popup-subtotal">
                                        <span class="cart-popup-subtotal-label">Subtotal:</span>
                                        <span class="cart-popup-subtotal-amount" id="cartTotal">₹0.00</span>
                                    </div>
                                    <div class="cart-popup-actions">
                                        <a href="<?php echo e(route('orders.checkout')); ?>" class="btn btn-primary w-100" id="checkoutBtn" style="display: none;">
                                            <i class="bi bi-credit-card"></i> Continue to Checkout
                                        </a>
                                        <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-primary w-100" id="viewCartBtn" style="display: none;">
                                            <i class="bi bi-cart"></i> View Cart
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Profile Icon -->
                            <div class="dropdown">
                                <div class="header-icon" id="profileDropdown" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><h6 class="dropdown-header"><?php echo e(auth()->user()->name); ?></h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>"><i class="bi bi-bag"></i> My Orders</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        <li><a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>"><i class="bi bi-shield-check"></i> Admin Panel</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="header-icon" title="Login">
                                <i class="bi bi-person-circle"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <main>
        <?php if(session('success')): ?>
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-shop"></i> B2B Marketplace</h5>
                    <p>Your trusted B2B eCommerce platform for business buyers and sellers.</p>
                </div>
                <div class="col-md-2">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('products.index')); ?>" class="text-white-50">Products</a></li>
                        <li><a href="#" class="text-white-50">About Us</a></li>
                        <li><a href="#" class="text-white-50">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6>For Sellers</h6>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('register')); ?>" class="text-white-50">Become a Seller</a></li>
                        <li><a href="#" class="text-white-50">Seller Dashboard</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6>Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50">Help Center</a></li>
                        <li><a href="#" class="text-white-50">FAQs</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo e(date('Y')); ?> B2B Marketplace. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cart Popup Functionality
        <?php if(auth()->guard()->check()): ?>
        let cartPopup = document.getElementById('cartPopup');
        let cartOverlay = document.getElementById('cartOverlay');
        let cartIcon = document.getElementById('cartIcon');
        let cartClose = document.getElementById('cartClose');
        let checkoutBtn = document.getElementById('checkoutBtn');
        let viewCartBtn = document.getElementById('viewCartBtn');
        
        function openCart() {
            cartOverlay.classList.add('show');
            cartPopup.classList.add('show');
            document.body.style.overflow = 'hidden';
            loadCartData();
        }
        
        function closeCart() {
            cartOverlay.classList.remove('show');
            cartPopup.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        function loadCartData() {
            fetch('<?php echo e(route("cart.data")); ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    // Update badge
                    if (document.getElementById('cartBadge')) {
                        document.getElementById('cartBadge').textContent = data.count;
                        document.getElementById('cartBadge').style.display = data.count > 0 ? 'flex' : 'none';
                    }
                    
                    // Update count
                    if (document.getElementById('cartCount')) {
                        document.getElementById('cartCount').textContent = data.count;
                    }
                    
                    // Update total
                    if (document.getElementById('cartTotal')) {
                        document.getElementById('cartTotal').textContent = '₹' + parseFloat(data.total).toFixed(2);
                    }
                    
                    let cartBody = document.getElementById('cartPopupBody');
                    
                    if (data.items.length === 0) {
                        cartBody.innerHTML = `
                            <div class="cart-empty">
                                <i class="bi bi-cart-x"></i>
                                <p>Your cart is empty</p>
                            </div>
                        `;
                        checkoutBtn.style.display = 'none';
                        viewCartBtn.style.display = 'none';
                    } else {
                        cartBody.innerHTML = data.items.map(item => `
                            <div class="cart-popup-item">
                                <img src="${item.image}" alt="${item.product_name}">
                                <div class="cart-popup-item-details">
                                    <div class="cart-popup-item-name">${item.product_name}</div>
                                    <div class="cart-popup-item-price">₹${parseFloat(item.price).toFixed(2)}</div>
                                    <div class="cart-quantity-controls">
                                        <button class="cart-quantity-btn decrease-qty" data-id="${item.id}">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" class="cart-quantity-input" value="${item.quantity}" min="1" data-id="${item.id}" readonly>
                                        <button class="cart-quantity-btn increase-qty" data-id="${item.id}">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    <a href="#" class="cart-popup-item-remove remove-cart-item" data-id="${item.id}">
                                        <i class="bi bi-trash"></i> Remove
                                    </a>
                                </div>
                            </div>
                        `).join('');
                        
                        checkoutBtn.style.display = 'block';
                        viewCartBtn.style.display = 'block';
                        
                        // Add event listeners
                        document.querySelectorAll('.remove-cart-item').forEach(btn => {
                            btn.addEventListener('click', function(e) {
                                e.preventDefault();
                                let itemId = this.getAttribute('data-id');
                                removeCartItem(itemId);
                            });
                        });
                        
                        document.querySelectorAll('.increase-qty').forEach(btn => {
                            btn.addEventListener('click', function() {
                                let itemId = this.getAttribute('data-id');
                                let qtyInput = this.parentElement.querySelector('.cart-quantity-input');
                                let currentQty = parseInt(qtyInput.value);
                                updateCartQuantity(itemId, currentQty + 1);
                            });
                        });
                        
                        document.querySelectorAll('.decrease-qty').forEach(btn => {
                            btn.addEventListener('click', function() {
                                let itemId = this.getAttribute('data-id');
                                let qtyInput = this.parentElement.querySelector('.cart-quantity-input');
                                let currentQty = parseInt(qtyInput.value);
                                if (currentQty > 1) {
                                    updateCartQuantity(itemId, currentQty - 1);
                                }
                            });
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading cart:', error);
                });
        }
        
        function removeCartItem(itemId) {
            fetch('<?php echo e(route("cart.remove")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({id: itemId})
            })
            .then(response => response.json())
            .then(data => {
                loadCartData();
            })
            .catch(error => {
                console.error('Error removing item:', error);
            });
        }
        
        function updateCartQuantity(itemId, quantity) {
            fetch('<?php echo e(url("/cart")); ?>/' + itemId, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({quantity: quantity})
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                return response.json().then(err => Promise.reject(err));
            })
            .then(data => {
                if (data.success) {
                    loadCartData();
                } else {
                    alert(data.message || 'Error updating cart');
                }
            })
            .catch(error => {
                console.error('Error updating quantity:', error);
                alert(error.message || 'Error updating cart quantity');
                loadCartData(); // Reload cart data anyway
            });
        }
        
        // Event listeners
        if (cartIcon) {
            cartIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                openCart();
            });
        }
        
        if (cartClose) {
            cartClose.addEventListener('click', function() {
                closeCart();
            });
        }
        
        if (cartOverlay) {
            cartOverlay.addEventListener('click', function() {
                closeCart();
            });
        }
        
        // Close on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && cartPopup.classList.contains('show')) {
                closeCart();
            }
        });
        
        // Load cart data on page load
        loadCartData();
        
        // Auto-open cart when item is added (listen for custom event)
        document.addEventListener('cartItemAdded', function() {
            openCart();
        });
        <?php endif; ?>
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/layouts/app.blade.php ENDPATH**/ ?>