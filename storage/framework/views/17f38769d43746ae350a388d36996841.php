

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Hi! <?php echo e(auth()->user()->name); ?></h1>
            <p class="text-muted">Quickly Review what's going on in your store</p>
        </div>
    </div>

    <!-- Overall Details -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-primary">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Total Sales</p>
                        <h4 class="mb-0">₹<?php echo e(number_format($stats['total_revenue'], 2)); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-success">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Total Orders</p>
                        <h4 class="mb-0"><?php echo e($stats['total_orders']); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-info">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Total Customers</p>
                        <h4 class="mb-0"><?php echo e($stats['total_customers']); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-warning">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Average Order Sale</p>
                        <h4 class="mb-0">₹<?php echo e(number_format($stats['average_order_value'], 2)); ?></h4>
                        <small class="text-success">↑0.00%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Details -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-primary">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Today's Sales</p>
                        <h4 class="mb-0">₹<?php echo e(number_format($stats['today_sales'], 2)); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-success">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Today's Orders</p>
                        <h4 class="mb-0"><?php echo e($stats['today_orders']); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-card">
                <div class="d-flex align-items-center">
                    <div class="admin-icon bg-info">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0 small">Today's Customers</p>
                        <h4 class="mb-0"><?php echo e($stats['today_customers']); ?></h4>
                        <small class="text-success">↑0%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Stock Threshold -->
        <div class="col-md-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Stock Threshold</h5>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 4px; margin-right: 10px; overflow: hidden;">
                                                    <?php if($product->images && count($product->images) > 0): ?>
                                                        <img src="<?php echo e(asset('storage/' . $product->images[0])); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <div class="d-flex align-items-center justify-content-center h-100">
                                                            <i class="bi bi-image text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <span><?php echo e(Str::limit($product->name, 30)); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo e($product->sku); ?></td>
                                        <td>₹<?php echo e(number_format($product->price, 2)); ?></td>
                                        <td><span class="badge bg-danger"><?php echo e($product->stock_quantity); ?></span></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No low stock products</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-md-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><a href="<?php echo e(route('admin.orders.show', $order)); ?>"><?php echo e($order->order_number); ?></a></td>
                                        <td><?php echo e($order->buyer ? $order->buyer->name : 'N/A'); ?></td>
                                        <td>₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning')); ?>">
                                                <?php echo e(ucfirst($order->order_status)); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No orders yet</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>