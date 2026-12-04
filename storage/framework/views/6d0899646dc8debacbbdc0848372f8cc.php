

<?php $__env->startSection('content'); ?>
<div class="container">
    <a href="<?php echo e(route('stock-movements.index')); ?>" class="btn btn-sm btn-secondary mb-3">← Back</a>

    <div class="card p-4">
        <h3 class="fw-bold mb-3">Stock Movement Details</h3>

        <table class="table table-bordered">
            <tr>
                <th style="width: 30%">Product</th>
                <td><?php echo e($stockMovement->product->name ?? 'Deleted Product'); ?></td>
            </tr>
            <tr>
                <th>Type</th>
                <td>
                    <span class="badge <?php echo e($stockMovement->type == 'IN' ? 'bg-success' : 'bg-danger'); ?>">
                        <?php echo e($stockMovement->type); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td><?php echo e($stockMovement->type == 'IN' ? '+' : '-'); ?><?php echo e($stockMovement->quantity); ?></td>
            </tr>
            <tr>
                <th>Notes</th>
                <td><?php echo e($stockMovement->notes ?? '-'); ?></td>
            </tr>
            <tr>
                <th>Date</th>
                <td><?php echo e($stockMovement->created_at->format('Y-m-d H:i')); ?></td>
            </tr>
            <tr>
                <th>Recorded By</th>
                <td><?php echo e($stockMovement->user->name ?? 'Admin'); ?></td>
            </tr>
        </table>

        <div class="d-flex gap-2 mt-3">
            <a href="<?php echo e(route('stock-movements.index')); ?>" class="btn btn-primary">Back to List</a>
            <form action="<?php echo e(route('stock-movements.destroy', $stockMovement->id)); ?>" method="POST" onsubmit="return confirm('Delete this movement? Stock will be restored.')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/stock-movements/show.blade.php ENDPATH**/ ?>