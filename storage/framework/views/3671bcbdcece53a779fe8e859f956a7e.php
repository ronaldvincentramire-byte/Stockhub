
<?php $__env->startSection('content'); ?>
<h3 class="fw-bold">Product Details</h3>
<div class="card p-4 mt-3">
    <h4><?php echo e($product->name); ?></h4>
    <p class="text-muted">SKU: <?php echo e($product->sku); ?> | Category: <?php echo e($product->category->name ?? 'N/A'); ?></p>
    <hr>
    <p><b>Price:</b> ₱<?php echo e(number_format($product->price, 2)); ?></p>
    <p><b>Quantity:</b> 
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->quantity <= 5): ?>
            <span class="badge bg-danger"><?php echo e($product->quantity); ?> LOW</span>
        <?php else: ?>
            <span class="badge bg-success"><?php echo e($product->quantity); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </p>
    <p><b>Created:</b> <?php echo e($product->created_at->format('Y-m-d H:i')); ?></p>
    <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning">Edit</a>
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">Back to List</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/products/show.blade.php ENDPATH**/ ?>