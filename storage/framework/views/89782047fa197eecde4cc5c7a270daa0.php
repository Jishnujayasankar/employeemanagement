

<?php $__env->startSection('content'); ?>
<h1>Employees</h1>
<a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary mb-3">Create Employee</a>
<table class="table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Position</th>
            <th>Languages</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($employee->name); ?></td>
                <td><?php echo e($employee->email); ?></td>
                <td><?php echo e($employee->position); ?></td>
                <td><?php echo e($employee->languages->pluck('name')->join(', ')); ?></td>
                <td>
                    <a href="<?php echo e(route('employees.show', $employee)); ?>" class="btn btn-sm btn-info">View</a>
                    <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form action="<?php echo e(route('employees.destroy', $employee)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5">No employees found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JISHNU JAYASANKAR\laravelinterviewnewproject\resources\views/employees/index.blade.php ENDPATH**/ ?>