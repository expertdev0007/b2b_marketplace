

<?php $__env->startSection('title', 'Pages'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Pages</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary">
                <i class="bi bi-download"></i> Export
            </button>
            <a href="<?php echo e(route('admin.pages.create')); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create Page
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="<?php echo e(route('admin.pages.index')); ?>" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search" value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div class="mt-3">
                <span class="text-muted"><?php echo e($pages->total()); ?> Results</span>
            </div>
        </div>
    </div>

    <!-- Pages Table -->
    <div class="admin-card">
        <div class="admin-card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Page Title</th>
                            <th>URL Key</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($page->id); ?></td>
                                <td><strong><?php echo e($page->title); ?></strong></td>
                                <td><?php echo e($page->url_key); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($page->is_active ? 'success' : 'secondary'); ?>">
                                        <?php echo e($page->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('admin.pages.edit', $page)); ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('admin.pages.destroy', $page)); ?>" onsubmit="return confirm('Are you sure?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                    <p class="text-muted mt-3">No pages found</p>
                                    <a href="<?php echo e(route('admin.pages.create')); ?>" class="btn btn-primary mt-2">
                                        <i class="bi bi-plus-circle"></i> Create Page
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($pages->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($pages->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADMIN\b2b-ecommerce\resources\views/admin/pages/index.blade.php ENDPATH**/ ?>