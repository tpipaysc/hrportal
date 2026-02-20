

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-4">
    <form method="GET" action="<?php echo e(url()->current()); ?>" class="d-flex gap-2">
        <input type="text" name="id" class="form-control" placeholder="Filter by ID" value="<?php echo e(request('id')); ?>">
        <input type="text" name="name" class="form-control" placeholder="Filter by Name" value="<?php echo e(request('name')); ?>">

        <button type="submit" class="btn btn-primary">Search</button>

        
        <a href="<?php echo e(url()->current()); ?>" class="btn btn-secondary">
            Reset
        </a>
    </form>

    <a href="<?php echo e(route('hr.employee.create')); ?>" class="btn btn-success">+ Add Employee</a>
</div>


<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Joining Date</th>
            <th>Department</th>
            <th>Branch</th>
            <th>Role</th>
            <th>Assign Work</th>
            <th>View Work</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($employee->id); ?></td>
            <td>
                <a href="<?php echo e(route('employee.show', $employee->id)); ?>" style="text-decoration: none; color: inherit;"
                    onmouseover="this.style.fontWeight='bold'; this.style.textDecoration='underline';"
                    onmouseout="this.style.fontWeight='normal'; this.style.textDecoration='none';">
                    <?php echo e($employee->name); ?>

                </a>
            </td>

            <td><?php echo e($employee->designation); ?></td>
            <td><?php echo e($employee->joining_date); ?></td>
            <td><?php echo e($employee->department); ?></td>
            <td><?php echo e($employee->branch ? $employee->branch->name . ' - ' . $employee->branch->city : 'N/A'); ?></td>
            <td><?php echo e($employee->user ? ucfirst(str_replace('_', ' ', $employee->user->role)) : 'N/A'); ?></td>
            <td>
                <a href="<?php echo e(route('employee.assign.work', $employee->id)); ?>"
                   class="btn btn-sm btn-primary">
                    Assign Work
                </a>
            </td>
            <td>
                <a href="<?php echo e(route('employee.view.work', $employee->id)); ?>"
                   class="btn btn-sm btn-info">
                    View Work
                </a>
            </td>

<td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('employee.show', $employee->id)); ?>" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('employee.edit', $employee->id)); ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="<?php echo e(route('employee.destroy', $employee->id)); ?>" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="9">No employees found.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($employees->withQueryString()->links()); ?> 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hrportal\resources\views/employee/index.blade.php ENDPATH**/ ?>