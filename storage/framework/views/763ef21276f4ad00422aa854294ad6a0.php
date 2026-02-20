

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-check me-2"></i>Staff Attendance Records</h2>
        <a href="<?php echo e(route(auth()->user()->role === 'hr' ? 'hr.attendance.index' : 'attendance.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-calendar3"></i> Calendar View
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route(Route::current()->getName())); ?>" class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label for="month" class="form-label">Month</label>
                    <select name="month" id="month" class="form-select">
                        <?php for($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo e($m); ?>" <?php echo e((request('month', date('n')) == $m) ? 'selected' : ''); ?>>
                                <?php echo e(date('F', mktime(0, 0, 0, $m, 1))); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="year" class="form-label">Year</label>
                    <select name="year" id="year" class="form-select">
                        <?php for($y = date('Y'); $y >= date('Y') - 2; $y--): ?>
                            <option value="<?php echo e($y); ?>" <?php echo e((request('year', date('Y')) == $y) ? 'selected' : ''); ?>>
                                <?php echo e($y); ?>

                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="employee" class="form-label">Employee</label>
                    <select name="employee" id="employee" class="form-select">
                        <option value="">All Employees</option>
                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($emp->id); ?>" <?php echo e(request('employee') == $emp->id ? 'selected' : ''); ?>>
                                <?php echo e($emp->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Present" <?php echo e(request('status') == 'Present' ? 'selected' : ''); ?>>Present</option>
                        <option value="Half Day" <?php echo e(request('status') == 'Half Day' ? 'selected' : ''); ?>>Half Day</option>
                        <option value="Work From Home" <?php echo e(request('status') == 'Work From Home' ? 'selected' : ''); ?>>WFH</option>
                        <option value="Absent" <?php echo e(request('status') == 'Absent' ? 'selected' : ''); ?>>Absent</option>
                        <option value="On Leave" <?php echo e(request('status') == 'On Leave' ? 'selected' : ''); ?>>On Leave</option>
                        <option value="Late" <?php echo e(request('status') == 'Late' ? 'selected' : ''); ?>>Late</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo e(route(Route::current()->getName())); ?>" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center border-success">
                <div class="card-body py-2">
                    <h4 class="text-success mb-0"><?php echo e($summary['present'] ?? 0); ?></h4>
                    <small class="text-muted">Present</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-warning">
                <div class="card-body py-2">
                    <h4 class="text-warning mb-0"><?php echo e($summary['half_day'] ?? 0); ?></h4>
                    <small class="text-muted">Half Day</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-info">
                <div class="card-body py-2">
                    <h4 class="text-info mb-0"><?php echo e($summary['wfh'] ?? 0); ?></h4>
                    <small class="text-muted">WFH</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-danger">
                <div class="card-body py-2">
                    <h4 class="text-danger mb-0"><?php echo e($summary['absent'] ?? 0); ?></h4>
                    <small class="text-muted">Absent</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-secondary">
                <div class="card-body py-2">
                    <h4 class="text-secondary mb-0"><?php echo e($summary['on_leave'] ?? 0); ?></h4>
                    <small class="text-muted">On Leave</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-primary">
                <div class="card-body py-2">
                    <h4 class="text-primary mb-0"><?php echo e($summary['late'] ?? 0); ?></h4>
                    <small class="text-muted">Late</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-check me-2"></i>
                Attendance Details - <?php echo e(date('F', mktime(0, 0, 0, request('month', date('n')), 1))); ?> <?php echo e(request('year', date('Y'))); ?>

            </h5>
            <span class="badge bg-light text-dark"><?php echo e($attendances->total()); ?> records</span>
        </div>
        <div class="card-body">
            <?php if($attendances->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>In Time</th>
                                <th>Out Time</th>
                                <th>Working Hours</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $statusColors = [
                                        'Present' => 'success',
                                        'Half Day' => 'warning',
                                        'Work From Home' => 'info',
                                        'Absent' => 'danger',
                                        'On Leave' => 'secondary',
                                        'Late' => 'warning'
                                    ];
                                    $statusIcons = [
                                        'Present' => '✅',
                                        'Half Day' => '⏰',
                                        'Work From Home' => '🏠',
                                        'Absent' => '❌',
                                        'On Leave' => '📋',
                                        'Late' => '⚠️'
                                    ];
                                    $color = $statusColors[$attendance->status] ?? 'secondary';
                                    $icon = $statusIcons[$attendance->status] ?? '•';
                                    
                                    // Calculate working hours
                                    $workingHours = '-';
                                    if ($attendance->in_time && $attendance->out_time) {
                                        $in = \Carbon\Carbon::parse($attendance->in_time);
                                        $out = \Carbon\Carbon::parse($attendance->out_time);
                                        $diff = $in->diff($out);
                                        $workingHours = $diff->format('%H:%I');
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e(\Carbon\Carbon::parse($attendance->attendance_date)->format('d M, Y')); ?></strong>
                                    </td>
                                    <td><?php echo e(\Carbon\Carbon::parse($attendance->attendance_date)->format('l')); ?></td>
                                    <td>
                                        <i class="bi bi-person-circle me-1"></i>
                                        <?php echo e($attendance->employee->name ?? 'Unknown'); ?>

                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($color); ?>">
                                            <?php echo e($icon); ?> <?php echo e($attendance->status); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php if($attendance->in_time): ?>
                                            <?php echo e(\Carbon\Carbon::parse($attendance->in_time)->format('h:i A')); ?>

                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($attendance->out_time): ?>
                                            <?php echo e(\Carbon\Carbon::parse($attendance->out_time)->format('h:i A')); ?>

                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($workingHours !== '-'): ?>
                                            <span class="badge bg-light text-dark"><?php echo e($workingHours); ?> hrs</span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($attendance->reason): ?>
                                            <small class="text-muted"><?php echo e($attendance->reason); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($attendance->employee): ?>
                                            <?php
                                                $assignWorkRoute = match(auth()->user()->role) {
                                                    'hr' => 'hr.employee.assign.work',
                                                    default => 'employee.assign.work'
                                                };
                                            ?>
                                            <a href="<?php echo e(route($assignWorkRoute, $attendance->employee->id)); ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Assign Work">
                                                <i class="bi bi-briefcase"></i> Assign Work
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    <?php echo e($attendances->appends(request()->query())->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted">No Attendance Records</h4>
                    <p class="text-muted">No attendance records found for the selected filters.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('month').addEventListener('change', function() {
        this.form.submit();
    });
    document.getElementById('year').addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/attendance/list.blade.php ENDPATH**/ ?>