

<?php $__env->startSection('content'); ?>
<div class="container">
    <h3 class="mb-3">Assigned Work (Employee Wise / Project Wise)</h3>

    
    <form method="GET" action="<?php echo e(route('assignwork.index')); ?>" class="mb-3">
        <div class="row">

            
            <div class="col-md-3">
                <label>Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" <?php echo e(($status=='all' || $status=='') ? 'selected' : ''); ?>>All Status</option>
                    <option value="Pending" <?php echo e($status=='Pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="Completed" <?php echo e($status=='Completed' ? 'selected' : ''); ?>>Completed</option>
                    <option value="In Progress" <?php echo e($status=='In Progress' ? 'selected' : ''); ?>>In Progress</option>
                </select>
            </div>

            
            <div class="col-md-3">
                <label>Project</label>
                <select name="project" class="form-select" onchange="this.form.submit()">
                    <option value="all" <?php echo e(($project=='all' || $project=='') ? 'selected' : ''); ?>>All Projects</option>

                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($proj); ?>" <?php echo e($project == $proj ? 'selected' : ''); ?>>
                            <?php echo e($proj); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Employee Name</th>
                <th>Project</th>
                <th>Work Details</th>
                <th>Status</th>
                <th>Work Date</th>
                <th>Assigned At</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $assignWorks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($work->id); ?></td>
                    <td><?php echo e($work->employee->name ?? 'Unknown'); ?></td>
                    <td><?php echo e($work->project_name); ?></td>
                    <td><?php echo e($work->work_details); ?></td>

                    <td>
                        <?php if($work->status == 'Pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>

                        <?php elseif($work->status == 'Completed'): ?>
                            <span class="badge bg-success">Completed</span>

                        <?php elseif($work->status == 'In Progress'): ?>
                            <span class="badge bg-primary">In Progress</span>

                        <?php else: ?>
                            <span class="badge bg-secondary"><?php echo e($work->status); ?></span>
                        <?php endif; ?>
                    </td>

                    <td><?php echo e(\Carbon\Carbon::parse($work->work_date)->format('d M Y')); ?></td>
                    <td><?php echo e($work->created_at->format('d M Y h:i A')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hrportal\resources\views/employee/assignedwork.blade.php ENDPATH**/ ?>