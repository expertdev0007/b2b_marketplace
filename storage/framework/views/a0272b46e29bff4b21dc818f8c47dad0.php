

<?php $__env->startSection('title', 'Orders'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Orders</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary">
                <i class="bi bi-download"></i> Export
            </button>
            <a href="#" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create Order
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Search" value="<?php echo e(request('search')); ?>">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <span class="text-muted"><?php echo e($orders->total()); ?> Results</span>
                    <button class="btn btn-outline-secondary ms-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID / Date / Status</th>
                            <th>Grand Total / Pay Via / Channel</th>
                            <th>Customer / Email / Location</th>
                            <th>Items</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div>
                                        <strong>#<?php echo e($order->order_number); ?></strong>
                                    </div>
                                    <div class="text-muted small">
                                        <?php echo e($order->created_at->format('Y-m-d H:i:s')); ?>

                                    </div>
                                    <div class="mt-1">
                                        <span class="badge bg-<?php echo e($order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'warning')); ?>">
                                            <?php echo e(ucfirst($order->order_status)); ?>

                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div><strong>₹<?php echo e(number_format($order->total_amount, 2)); ?></strong></div>
                                    <div class="text-muted small"><?php echo e(ucfirst(str_replace('_', ' ', $order->payment_method))); ?></div>
                                    <div class="text-muted small">Default</div>
                                </td>
                                <td>
                                    <div><strong><?php echo e($order->buyer->name ?? 'N/A'); ?></strong></div>
                                    <div class="text-muted small"><?php echo e($order->buyer->email ?? 'N/A'); ?></div>
                                    <div class="text-muted small">
                                        <?php if($order->buyer && $order->buyer->businessProfile): ?>
                                            <?php echo e($order->buyer->businessProfile->city); ?>, <?php echo e($order->buyer->businessProfile->state); ?>

                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?php $__currentLoopData = $order->items->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div style="width: 40px; height: 40px; background: #f3f4f6; border-radius: 4px; position: relative;">
                                                <?php if($item->product && $item->product->images && count($item->product->images) > 0): ?>
                                                    <img src="<?php echo e(asset('storage/' . $item->product->images[0])); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                                                <?php else: ?>
                                                    <div class="d-flex align-items-center justify-content-center h-100">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="badge bg-danger position-absolute top-0 end-0" style="font-size: 10px;"><?php echo e($item->quantity); ?></span>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($order->items->count() > 2): ?>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-arrow-right text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No orders found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if($orders->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($orders->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>