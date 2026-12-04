

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold mb-0">Dashboard</h3>
        <p class="text-muted">Welcome back! Here's what's happening in your inventory.</p>
    </div>
    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">+ Add Product</a>
</div>


<div class="row mt-3">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white p-3">
            <small>Total Products</small>
            <h3 class="mb-0"><?php echo e($totalProducts ?? 0); ?></h3>
            <small>All items in stock</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white p-3">
            <small>Total Categories</small>
            <h3 class="mb-0"><?php echo e($totalCategories ?? 0); ?></h3>
            <small>Product categories</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning p-3">
            <small>Total Students</small>
            <h3 class="mb-0"><?php echo e($totalStudents ?? 0); ?></h3>
            <small>Registered students</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white p-3">
            <small>Low Stock (≤ 5)</small>
            <h3 class="mb-0"><?php echo e($lowStockCount ?? 0); ?></h3>
            <small>Needs restocking</small>
        </div>
    </div>
</div>


<div class="card p-3 mb-3 bg-light">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <small class="text-muted">Total Inventory Value</small>
            <h3 class="mb-0">₱<?php echo e(number_format($totalValue ?? 0, 2)); ?></h3>
        </div>
        <div class="text-end">
            <small class="text-muted">Formula</small>
            <div>Price × Quantity</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card p-3 mb-3">
            <h5>Quick Actions</h5>
            <p class="text-muted">Manage your inventory quickly.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary btn-sm">View Products</a>
                <a href="<?php echo e(route('categories.index')); ?>" class="btn btn-outline-primary btn-sm">View Categories</a>
                <a href="<?php echo e(route('stock-movements.index')); ?>" class="btn btn-outline-primary btn-sm">Stock Movements</a>
                <a href="<?php echo e(route('students.index')); ?>" class="btn btn-outline-primary btn-sm">Students</a>
            </div>
        </div>

        <div class="card p-3">
            <h5>Low Stock Products</h5>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lowStockProducts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?php echo e($p->name); ?> (<?php echo e($p->sku); ?>)</span>
                    <span class="badge bg-danger">Qty: <?php echo e($p->quantity); ?></span>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-muted mb-0">No low stock products. Good job!</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="col-md-5">
        
        <div class="card p-3 mb-3">
            <h5>Recent Stock Movements</h5>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentMovements ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <div>
                        <div class="fw-semibold"><?php echo e($m->product->name ?? 'Deleted Product'); ?></div>
                        <small class="text-muted"><?php echo e($m->notes ?? '-'); ?></small>
                    </div>
                    <span class="badge <?php echo e($m->type == 'IN' ? 'bg-success' : 'bg-danger'); ?>"><?php echo e($m->type); ?> <?php echo e($m->quantity); ?></span>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-muted mb-0">No movements yet.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="card p-3">
            <h5>System Info</h5>
            <div>App: <strong>StockHub</strong></div>
            <div>Status: <span class="badge bg-success">Running</span></div>
            <div>Port: <strong>8001</strong></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/dashboard/index.blade.php ENDPATH**/ ?>