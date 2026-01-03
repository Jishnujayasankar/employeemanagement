

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Edit Employee</h1>
    <form action="<?php echo e(route('employees.update', $employee)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name', $employee->name)); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?php echo e(old('email', $employee->email)); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="<?php echo e(old('phone', $employee->phone)); ?>">
        </div>
        <div class="form-group">
            <label for="position">Position</label>
            <input type="text" name="position" id="position" class="form-control" value="<?php echo e(old('position', $employee->position)); ?>" required>
        </div>
        <div class="form-group">
            <label>Languages</label>
            <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="languages[]" value="<?php echo e($language->id); ?>" id="language<?php echo e($language->id); ?>" <?php echo e($employee->languages->contains($language) ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="language<?php echo e($language->id); ?>">
                        <?php echo e($language->name); ?>

                    </label>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JISHNU JAYASANKAR\laravelinterviewnewproject\resources\views/employees/edit.blade.php ENDPATH**/ ?>