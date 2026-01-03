

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Employee Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?php echo e($employee->name); ?></h5>
            <p class="card-text"><strong>Email:</strong> <?php echo e($employee->email); ?></p>
            <p class="card-text"><strong>Phone:</strong> <?php echo e($employee->phone); ?></p>
            <p class="card-text"><strong>Position:</strong> <?php echo e($employee->position); ?></p>
            <p class="card-text"><strong>Languages:</strong> <?php echo e($employee->languages->pluck('name')->join(', ')); ?></p>
        </div>
    </div>
    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary mt-3">Back</a>
    <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-warning mt-3">Edit</a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JISHNU JAYASANKAR\laravelinterviewnewproject\resources\views/employees/show.blade.php ENDPATH**/ ?>