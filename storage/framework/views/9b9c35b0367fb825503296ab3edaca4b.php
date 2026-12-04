

<?php $__env->startSection('content'); ?>
<div class="container">
    <a href="<?php echo e(route('students.index')); ?>" class="btn btn-sm btn-secondary mb-3">← Back</a>

    <div class="card p-4">
        <h4 class="fw-bold mb-3">Edit Student</h4>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><div><?php echo e($e); ?></div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form action="<?php echo e(route('students.update', $student->id)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $student->name)); ?>" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $student->email)); ?>" required>
            </div>

            <div class="mb-3">
                <label>Course</label>
                <input type="text" name="course" class="form-control" value="<?php echo e(old('course', $student->course ?? $student->program)); ?>" placeholder="e.g. BSIT" required>
            </div>

            <div class="mb-3">
                <label>Year Level</label>
                
                <select name="year_level" class="form-control" required>
                    <option value="">Select Year Level</option>
                    <option value="1st Year" <?php echo e(old('year_level', $student->year_level ?? $student->year) == '1st Year' ? 'selected' : ''); ?>>1st Year</option>
                    <option value="2nd Year" <?php echo e(old('year_level', $student->year_level ?? $student->year) == '2nd Year' ? 'selected' : ''); ?>>2nd Year</option>
                    <option value="3rd Year" <?php echo e(old('year_level', $student->year_level ?? $student->year) == '3rd Year' ? 'selected' : ''); ?>>3rd Year</option>
                    <option value="4th Year" <?php echo e(old('year_level', $student->year_level ?? $student->year) == '4th Year' ? 'selected' : ''); ?>>4th Year</option>
                </select>
            </div>

            <button class="btn btn-primary">Update Student</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\cc106_project_template\resources\views/students/edit.blade.php ENDPATH**/ ?>