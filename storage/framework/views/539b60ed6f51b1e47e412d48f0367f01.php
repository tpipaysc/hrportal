

<?php $__env->startSection('content'); ?>

<style>
    /* Dashboard UI Enhancements */
    .card { border-radius: 12px !important; }
    .card-header {
        border-radius: 12px 12px 0 0 !important;
        font-size: 1.1rem;
    }
    .section-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 20px;
        text-align: center;
    }
    .task-list li {
        margin-bottom: 6px;
        font-size: 0.95rem;
    }
</style>

<div class="container py-4">

    
    <h2 class="section-title">Welcome, <?php echo e($employee->name); ?> 👋</h2>

    
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white fw-semibold">
            🔔 Notifications
        </div>
        <div class="card-body">
            <?php if(!empty($notifications) && count($notifications)): ?>
                <ul class="task-list">
                    <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>• <?php echo $note; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No new notifications.</p>
            <?php endif; ?>
        </div>
    </div>


    
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-semibold">
            📝 Task Overview
        </div>

        <div class="card-body row g-4">

            <div class="col-md-4">
                <h5 class="text-primary fw-bold mb-2">📌 Pending</h5>
                <ul class="task-list">
                    <?php $__empty_1 = true; $__currentLoopData = $pendingTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><?php echo e($task->work_details); ?> — <small><?php echo e($task->work_date); ?></small></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-muted">No pending tasks</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="text-warning fw-bold mb-2">🕒 In Progress</h5>
                <ul class="task-list">
                    <?php $__empty_1 = true; $__currentLoopData = $inProgressTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><?php echo e($task->work_details); ?> — <small><?php echo e($task->work_date); ?></small></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-muted">No tasks in progress</li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="text-success fw-bold mb-2">✅ Completed</h5>
                <ul class="task-list">
                    <?php $__empty_1 = true; $__currentLoopData = $completedTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><?php echo e($task->work_details); ?> — <small><?php echo e($task->work_date); ?></small></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-muted">No completed tasks</li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </div>


    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('staff.dashboard')); ?>" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select Month</label>
                    <input type="month" name="month" class="form-control"
                           value="<?php echo e(request('month', now()->format('Y-m'))); ?>">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">View</button>
                </div>
            </form>
        </div>
    </div>


    <div class="row g-4">

        
       <div class="col-md-6">
    <div class="card shadow-sm h-100 border-primary">
        <div class="card-header bg-primary text-white fw-semibold">
            📅 Attendance — <?php echo e(\Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y')); ?>

        </div>
        <div class="card-body">
            <p><strong>Present:</strong> <?php echo e($attendance->where('status','Present')->count()); ?></p>
            <p><strong>Absent:</strong> <?php echo e($attendance->where('status','Absent')->count()); ?></p>
            <p><strong>Half Day:</strong> <?php echo e($attendance->where('status','Half Day')->count()); ?></p>
            <p><strong>Work From Home:</strong> <?php echo e($attendance->where('status','Work From Home')->count()); ?></p>
            <p><strong>On Leave:</strong> <?php echo e($attendance->where('status','On Leave')->count()); ?></p>
            <p><strong>Late:</strong> <?php echo e($attendance->where('status','Late')->count()); ?></p>
        </div>
    </div>
</div>


        
        <div class="col-md-6">
            <div class="card shadow-sm h-100 border-success">
                <div class="card-header bg-success text-white fw-semibold">
                    💰 Salary Details
                </div>
                <div class="card-body">
                    <?php if($payroll): ?>
                        <p><strong>Gross:</strong> ₹<?php echo e(number_format($payroll->gross_salary, 2)); ?></p>
                        <p><strong>Net:</strong> ₹<?php echo e(number_format($payroll->net_salary, 2)); ?></p>

                        <a href="<?php echo e(route('payroll.payslip', $payroll->id)); ?>"
                           target="_blank"
                           class="btn btn-outline-dark mt-2">
                            🖨️ Print Payslip
                        </a>
                    <?php else: ?>
                        <p class="text-danger">No payroll found for this month.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>


    
    <div class="card shadow-sm my-4">
        <div class="card-header bg-dark text-white fw-semibold">
            ⚙️ Quick Actions
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">

                <li class="list-group-item">
                    <a href="<?php echo e(route('staff.leave.request')); ?>" class="fw-semibold">
                        📝 Apply for Leave
                    </a>
                </li>

                <li class="list-group-item">
                    <a href="<?php echo e(route('staff.resignation.request')); ?>" class="fw-semibold">
                        📤 Submit Resignation
                    </a>
                </li>

            </ul>
        </div>
    </div>


    
    <div class="card shadow-sm mb-4 border-warning">
        <div class="card-header bg-warning fw-semibold">
            🎉 Birthdays This Month
        </div>
        <div class="card-body">
            <?php $__empty_1 = true; $__currentLoopData = $birthdays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <p>🎂 <strong><?php echo e($b->name); ?></strong> — <?php echo e(\Carbon\Carbon::parse($b->dob)->format('d M')); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted">No birthdays this month.</p>
            <?php endif; ?>
        </div>
    </div>


    
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-dark text-white fw-semibold">
            🗓️ Attendance (Last 30 Days)
        </div>

        <div class="card-body">
            <div class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-3 text-center">

                <?php for($i = 0; $i < 30; $i++): ?>
                    <?php
                        $date = \Carbon\Carbon::today()->subDays(29 - $i)->format('Y-m-d');
                        $label = \Carbon\Carbon::parse($date)->format('d M (D)');
                        $status = $calendarData[$date]->status ?? 'N/A';

                        $color = match($status) {
                            'Present' => 'success',
                            'Leave' => 'warning',
                            default => 'secondary'
                        };
                    ?>

                    <div class="col">
                        <div class="p-2 border rounded small">
                            <div class="fw-semibold"><?php echo e($label); ?></div>
                            <span class="badge bg-<?php echo e($color); ?>"><?php echo e($status); ?></span>
                        </div>
                    </div>

                <?php endfor; ?>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/dashboard/staff.blade.php ENDPATH**/ ?>