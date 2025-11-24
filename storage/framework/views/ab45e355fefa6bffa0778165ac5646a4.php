

<?php $__env->startSection('title', 'Sales Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Sales</h1>
        <div class="d-flex gap-2">
            <input type="date" class="form-control" value="<?php echo e($startDate); ?>" style="width: 150px;">
            <input type="date" class="form-control" value="<?php echo e($endDate); ?>" style="width: 150px;">
        </div>
    </div>

    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <h5>Total Sales</h5>
            <h2 class="text-primary">₹<?php echo e(number_format($totalSales, 2)); ?></h2>
            <span class="text-success">↑0%</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Purchase Funnel</h5>
                </div>
                <div class="admin-card-body">
                    <div class="mb-2">
                        <strong>Total visits:</strong> <?php echo e($funnel['visits']); ?>

                    </div>
                    <div class="mb-2">
                        <strong>Product Views:</strong> <?php echo e($funnel['product_views']); ?>

                    </div>
                    <div class="mb-2">
                        <strong>Added to Cart:</strong> <?php echo e($funnel['added_to_cart']); ?>

                    </div>
                    <div class="mb-2">
                        <strong>Purchased:</strong> <?php echo e($funnel['purchased']); ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Abandoned Carts</h5>
                </div>
                <div class="admin-card-body">
                    <div class="mb-2">
                        <strong>Abandoned Revenue:</strong> ₹<?php echo e(number_format($abandonedRevenue, 2)); ?>

                        <span class="text-success">↑ 0%</span>
                    </div>
                    <div class="mb-2">
                        <strong>Abandoned Carts:</strong> <?php echo e($abandonedCarts->count()); ?>

                        <span class="text-success">↑ 0%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/admin/reporting/sales.blade.php ENDPATH**/ ?>