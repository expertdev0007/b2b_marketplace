

<?php $__env->startSection('title', 'Home - B2B eCommerce Platform'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Banner Slider Section -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div style="position: relative; height: 500px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                     class="d-block w-100" 
                     alt="Ecommerce Shopping" 
                     style="object-fit: cover; height: 100%; width: 100%;">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); padding: 40px; border-radius: 15px; backdrop-filter: blur(5px);">
                    <h1 class="display-4 fw-bold mb-3">Get UPTO 40% OFF on your 1st order</h1>
                    <p class="lead mb-4">Shop now and enjoy amazing discounts on your first purchase!</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light btn-lg">
                        SHOP NOW <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="carousel-item">
            <div style="position: relative; height: 500px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                     class="d-block w-100" 
                     alt="Business Shopping" 
                     style="object-fit: cover; height: 100%; width: 100%;">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); padding: 40px; border-radius: 15px; backdrop-filter: blur(5px);">
                    <h1 class="display-4 fw-bold mb-3">B2B Marketplace</h1>
                    <p class="lead mb-4">Connect with verified businesses and grow your enterprise</p>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg">
                        Get Started <i class="bi bi-person-plus"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="carousel-item">
            <div style="position: relative; height: 500px; overflow: hidden;">
                <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                     class="d-block w-100" 
                     alt="Online Shopping" 
                     style="object-fit: cover; height: 100%; width: 100%;">
                <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); padding: 40px; border-radius: 15px; backdrop-filter: blur(5px);">
                    <h1 class="display-4 fw-bold mb-3">New Collections Available!</h1>
                    <p class="lead mb-4">Explore our latest product collections and discover amazing deals</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light btn-lg">
                        View Collections <i class="bi bi-grid"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- Features Section -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-3 col-6">
            <div class="text-center">
                <div class="mb-3">
                    <i class="bi bi-truck" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h6 class="fw-bold">Free Shipping</h6>
                <p class="text-muted small mb-0">Enjoy free shipping on all orders</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center">
                <div class="mb-3">
                    <i class="bi bi-arrow-repeat" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h6 class="fw-bold">Product Replace</h6>
                <p class="text-muted small mb-0">Easy Product Replacement Available!</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center">
                <div class="mb-3">
                    <i class="bi bi-credit-card" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h6 class="fw-bold">EMI Available</h6>
                <p class="text-muted small mb-0">No cost EMI available on all major credit cards</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center">
                <div class="mb-3">
                    <i class="bi bi-headset" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h6 class="fw-bold">24/7 Support</h6>
                <p class="text-muted small mb-0">Dedicated 24/7 support via chat and email</p>
            </div>
        </div>
    </div>
</div>

<!-- Categories with Products Section -->
<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(isset($categoryProducts[$category->id]) && $categoryProducts[$category->id]->count() > 0): ?>
        <div class="container my-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-2"><?php echo e($category->name); ?></h2>
                    <p class="text-muted">Explore our <?php echo e(strtolower($category->name)); ?> collection</p>
                </div>
                <a href="<?php echo e(route('products.index', ['category' => $category->id])); ?>" class="btn btn-outline-primary">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            
            <div class="row g-4">
                <?php $__currentLoopData = $categoryProducts[$category->id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-3 col-6">
                        <div class="card product-card h-100">
                            <div style="height: 250px; overflow: hidden; background: #f3f4f6; position: relative;">
                                <?php if($product->images && count($product->images) > 0): ?>
                                    <img src="<?php echo e(asset('storage/' . $product->images[0])); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-image" style="font-size: 4rem; color: #9ca3af;"></i>
                                    </div>
                                <?php endif; ?>
                                <?php if($product->is_featured): ?>
                                    <span class="badge bg-warning position-absolute top-0 end-0 m-2">Featured</span>
                                <?php endif; ?>
                                <?php if($product->compare_price): ?>
                                    <?php
                                        $discount = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                    ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2"><?php echo e(round($discount)); ?>% OFF</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title fw-bold"><?php echo e(Str::limit($product->name, 50)); ?></h6>
                                <p class="text-muted small mb-2"><?php echo e(Str::limit($product->description, 60)); ?></p>
                                <div class="mb-2">
                                    <span class="text-primary fw-bold fs-5">₹<?php echo e(number_format($product->price, 2)); ?></span>
                                    <?php if($product->compare_price): ?>
                                        <small class="text-muted"><del>₹<?php echo e(number_format($product->compare_price, 2)); ?></del></small>
                                    <?php endif; ?>
                                </div>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-box"></i> MOQ: <?php echo e($product->min_order_quantity); ?> <?php echo e($product->unit); ?>

                                    <?php if($product->stock_quantity > 0): ?>
                                        <span class="badge bg-success ms-2">In Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger ms-2">Out of Stock</span>
                                    <?php endif; ?>
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn btn-primary btn-sm flex-fill">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <?php if($product->isInStock() && auth()->check() && auth()->user()->isCustomer()): ?>
                                        <button type="button" class="btn btn-outline-primary btn-sm flex-fill" onclick="addToCartQuick(<?php echo e($product->id); ?>, <?php echo e($product->min_order_quantity); ?>)">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<!-- Featured Products Section -->
<?php if($featuredProducts->count() > 0): ?>
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2">Featured Products</h2>
                <p class="text-muted">Discover our most popular products</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-3 col-6">
                    <div class="card product-card h-100">
                        <div style="height: 250px; overflow: hidden; background: #f3f4f6; position: relative;">
                            <?php if($product->images && count($product->images) > 0): ?>
                                <img src="<?php echo e(asset('storage/' . $product->images[0])); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img-top" 
                                     alt="<?php echo e($product->name); ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                            <?php endif; ?>
                            <span class="badge bg-warning position-absolute top-0 end-0 m-2">Featured</span>
                            <?php if($product->compare_price): ?>
                                <?php
                                    $discount = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2"><?php echo e(round($discount)); ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold"><?php echo e(Str::limit($product->name, 50)); ?></h6>
                            <p class="text-muted small mb-2"><?php echo e(Str::limit($product->description, 60)); ?></p>
                            <div class="mb-2">
                                <span class="text-primary fw-bold fs-5">₹<?php echo e(number_format($product->price, 2)); ?></span>
                                <?php if($product->compare_price): ?>
                                    <small class="text-muted"><del>₹<?php echo e(number_format($product->compare_price, 2)); ?></del></small>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-box"></i> MOQ: <?php echo e($product->min_order_quantity); ?> <?php echo e($product->unit); ?>

                                <?php if($product->stock_quantity > 0): ?>
                                    <span class="badge bg-success ms-2">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger ms-2">Out of Stock</span>
                                <?php endif; ?>
                            </p>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn btn-primary btn-sm flex-fill">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                    <?php if($product->isInStock() && auth()->check() && auth()->user()->isCustomer()): ?>
                                    <form action="<?php echo e(route('cart.store')); ?>" method="POST" class="flex-fill">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                        <input type="hidden" name="quantity" value="<?php echo e($product->min_order_quantity); ?>">
                                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Latest Products Section -->
<?php if($latestProducts->count() > 0): ?>
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2">Latest Products</h2>
                <p class="text-muted">Check out our newest additions</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-3 col-6">
                    <div class="card product-card h-100">
                        <div style="height: 250px; overflow: hidden; background: #f3f4f6; position: relative;">
                            <?php if($product->images && count($product->images) > 0): ?>
                                <img src="<?php echo e(asset('storage/' . $product->images[0])); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img-top" 
                                     alt="<?php echo e($product->name); ?>" 
                                     style="width: 100%; height: 100%; object-fit: cover; opacity: 0.7;">
                            <?php endif; ?>
                            <span class="badge bg-info position-absolute top-0 end-0 m-2">New</span>
                            <?php if($product->compare_price): ?>
                                <?php
                                    $discount = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2"><?php echo e(round($discount)); ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold"><?php echo e(Str::limit($product->name, 50)); ?></h6>
                            <p class="text-muted small mb-2"><?php echo e(Str::limit($product->description, 60)); ?></p>
                            <div class="mb-2">
                                <span class="text-primary fw-bold fs-5">₹<?php echo e(number_format($product->price, 2)); ?></span>
                                <?php if($product->compare_price): ?>
                                    <small class="text-muted"><del>₹<?php echo e(number_format($product->compare_price, 2)); ?></del></small>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-box"></i> MOQ: <?php echo e($product->min_order_quantity); ?> <?php echo e($product->unit); ?>

                                <?php if($product->stock_quantity > 0): ?>
                                    <span class="badge bg-success ms-2">In Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-danger ms-2">Out of Stock</span>
                                <?php endif; ?>
                            </p>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn btn-primary btn-sm flex-fill">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                    <?php if($product->isInStock() && auth()->check() && auth()->user()->isCustomer()): ?>
                                    <form action="<?php echo e(route('cart.store')); ?>" method="POST" class="flex-fill">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                        <input type="hidden" name="quantity" value="<?php echo e($product->min_order_quantity); ?>">
                                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<!-- Newsletter Section -->
<div class="container my-5">
    <div class="card bg-primary text-white">
        <div class="card-body text-center py-5">
            <h3 class="fw-bold mb-3">Get Ready for our Fun Newsletter!</h3>
            <p class="mb-4">Subscribe to stay in touch.</p>
            <form class="d-flex justify-content-center gap-2" style="max-width: 500px; margin: 0 auto;">
                <input type="email" class="form-control" placeholder="Enter your email" style="max-width: 300px;">
                <button type="submit" class="btn btn-light">
                    <i class="bi bi-envelope"></i> Subscribe
                </button>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function addToCartQuick(productId, quantity) {
        fetch('<?php echo e(route("cart.store")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.dispatchEvent(new CustomEvent('cartItemAdded'));
                showNotification('Product added to cart!', 'success');
            } else {
                showNotification(data.message || 'Error adding product to cart', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error adding product to cart', 'error');
        });
    }
    
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/welcome.blade.php ENDPATH**/ ?>