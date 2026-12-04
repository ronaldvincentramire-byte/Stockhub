<!DOCTYPE html>
<html>
<head>
    <title>StockHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f4f9; }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,.2); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('dashboard')); ?>">📦 StockHub</a>
        <div class="d-flex gap-3 align-items-center">
            <a class="text-white text-decoration-none" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
            <a class="text-white text-decoration-none" href="<?php echo e(route('products.index')); ?>">Products</a>
            <a class="text-white text-decoration-none" href="<?php echo e(route('categories.index')); ?>">Categories</a>
            <a class="text-white text-decoration-none" href="<?php echo e(route('stock-movements.index')); ?>">Stock</a>
            <a class="text-white text-decoration-none" href="<?php echo e(route('students.index')); ?>">Students</a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</div>

</body>
</html><?php /**PATH C:\cc106_project_template\resources\views/layouts/app.blade.php ENDPATH**/ ?>