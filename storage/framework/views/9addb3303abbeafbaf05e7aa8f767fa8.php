
<?php $__env->startSection('content'); ?>
<div class="container"><h2>Edit Category</h2><div class="card"><div class="card-body">
<form action="<?php echo e(route('categories.update', $category->id)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" value="<?php echo e(old('name', $category->name)); ?>" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $category->description)); ?></textarea></div>
<button type="submit" class="btn btn-primary">Update Category</button><a href="<?php echo e(route('categories.index')); ?>" class="btn btn-secondary">Cancel</a>
</form></div></div></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/categories/edit.blade.php ENDPATH**/ ?>