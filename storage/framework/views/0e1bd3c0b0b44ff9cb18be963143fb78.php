
<?php $__env->startSection('content'); ?>
<div class="container"><h2>Create Category</h2><div class="card"><div class="card-body">
<form action="<?php echo e(route('categories.store')); ?>" method="POST"><?php echo csrf_field(); ?>
<div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea></div>
<button type="submit" class="btn btn-primary">Save Category</button><a href="<?php echo e(route('categories.index')); ?>" class="btn btn-secondary">Cancel</a>
</form></div></div></div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/categories/create.blade.php ENDPATH**/ ?>