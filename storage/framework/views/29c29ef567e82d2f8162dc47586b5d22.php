

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-journal-text me-2"></i>All Employee Work Reports</h2>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('workreport.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?php echo e($date); ?>">
                </div>
                <div class="col-md-3">
                    <label for="employee" class="form-label">Employee</label>
                    <select name="employee" id="employee" class="form-select">
                        <option value="">All Employees</option>
                        <?php $__currentLoopData = $employees ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($emp->id); ?>" <?php echo e(request('employee') == $emp->id ? 'selected' : ''); ?>>
                                <?php echo e($emp->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo e(request('from_date')); ?>">
                </div>
                <div class="col-md-2">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo e(request('to_date')); ?>">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo e(route('workreport.index')); ?>" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body py-2">
                    <h4 class="text-primary mb-0"><?php echo e($reports->count()); ?></h4>
                    <small class="text-muted">Reports Found</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body py-2">
                    <h4 class="text-success mb-0"><?php echo e($reports->unique('user_id')->count()); ?></h4>
                    <small class="text-muted">Employees Submitted</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body py-2">
                    <h4 class="text-info mb-0"><?php echo e($reports->whereNotNull('project_name')->unique('project_name')->count()); ?></h4>
                    <small class="text-muted">Projects</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body py-2">
                    <h4 class="text-warning mb-0"><?php echo e($reports->whereNotNull('issues')->where('issues', '!=', '')->count()); ?></h4>
                    <small class="text-muted">Issues Reported</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Work Reports Table -->
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-check me-2"></i>
                Work Reports 
                <?php if(request('from_date') && request('to_date')): ?>
                    (<?php echo e(\Carbon\Carbon::parse(request('from_date'))->format('d M')); ?> - <?php echo e(\Carbon\Carbon::parse(request('to_date'))->format('d M, Y')); ?>)
                <?php else: ?>
                    – <?php echo e(\Carbon\Carbon::parse($date)->format('d M, Y')); ?>

                <?php endif; ?>
            </h5>
            <span class="badge bg-light text-dark"><?php echo e($reports->count()); ?> records</span>
        </div>
        <div class="card-body">
            <?php if($reports->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Employee</th>
                                <th>Project Name</th>
                                <th>Tasks Done</th>
                                <th>Issues Faced</th>
                                <th>Next Plan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e(\Carbon\Carbon::parse($r->report_date)->format('d M, Y')); ?></strong>
                                    <br><small class="text-muted"><?php echo e(\Carbon\Carbon::parse($r->report_date)->format('l')); ?></small>
                                </td>
                                <td>
                                    <i class="bi bi-person-circle me-1"></i>
                                    <?php echo e($r->user->name ?? 'Unknown'); ?>

                                </td>
                                <td>
                                    <?php if($r->project_name): ?>
                                        <span class="badge bg-primary"><?php echo e($r->project_name); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span title="<?php echo e($r->tasks_done); ?>">
                                        <?php echo e($r->tasks_done); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($r->issues): ?>
                                        <span class="text-danger" title="<?php echo e($r->issues); ?>">
                                            ⚠️ <?php echo e($r->issues); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-success">✅ None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($r->next_plan): ?>
                                        <span title="<?php echo e($r->next_plan); ?>">
                                            <?php echo e($r->next_plan); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted">No Work Reports Found</h4>
                    <p class="text-muted">No work reports submitted for the selected date/filters.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/workreports/index.blade.php ENDPATH**/ ?>