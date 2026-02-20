

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-journal-text me-2"></i>My Work Reports</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReportModal">
            <i class="bi bi-plus-circle"></i> Submit New Report
        </button>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Summary Cards -->
    <?php
        $todayCount = $reports->where('report_date', now()->toDateString())->count();
        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();
        $weekCount = $reports->filter(function($r) use ($weekStart, $weekEnd) {
            return $r->report_date >= $weekStart && $r->report_date <= $weekEnd;
        })->count();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $monthCount = $reports->filter(function($r) use ($monthStart, $monthEnd) {
            return $r->report_date >= $monthStart && $r->report_date <= $monthEnd;
        })->count();
    ?>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body py-2">
                    <h4 class="text-primary mb-0"><?php echo e($reports->count()); ?></h4>
                    <small class="text-muted">Total Reports</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body py-2">
                    <h4 class="text-success mb-0"><?php echo e($todayCount); ?></h4>
                    <small class="text-muted">Today's Reports</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-info">
                <div class="card-body py-2">
                    <h4 class="text-info mb-0"><?php echo e($weekCount); ?></h4>
                    <small class="text-muted">This Week</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body py-2">
                    <h4 class="text-warning mb-0"><?php echo e($monthCount); ?></h4>
                    <small class="text-muted">This Month</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Work Reports Table -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>All Work Reports</h5>
        </div>
        <div class="card-body">
            <?php if($reports->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Project Name</th>
                                <th>Tasks Done</th>
                                <th>Issues Faced</th>
                                <th>Next Day Plan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong><?php echo e(\Carbon\Carbon::parse($r->report_date)->format('d M, Y')); ?></strong>
                                </td>
                                <td><?php echo e(\Carbon\Carbon::parse($r->report_date)->format('l')); ?></td>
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
                                            <?php echo e($r->issues); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-success">None</span>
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
                    <p class="text-muted">You haven't submitted any work reports yet.</p>
                    <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addReportModal">
                        <i class="bi bi-plus-circle"></i> Submit Your First Report
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Add Report Modal -->
<div class="modal fade" id="addReportModal" tabindex="-1" aria-labelledby="addReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addReportModalLabel">
                    <i class="bi bi-journal-plus me-2"></i>Submit Work Report
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('workreport.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="project_name" class="form-label">Project Name</label>
                        <input type="text" class="form-control" id="project_name" name="project_name" 
                               placeholder="e.g., Employee Dashboard, HR Module">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tasks_done" class="form-label">Tasks Done Today <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="tasks_done" name="tasks_done" rows="4" 
                                  placeholder="List the tasks you completed today..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="issues" class="form-label">Issues Faced</label>
                        <textarea class="form-control" id="issues" name="issues" rows="2" 
                                  placeholder="Any blockers or issues you faced..."></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="next_plan" class="form-label">Next Day Plan</label>
                        <textarea class="form-control" id="next_plan" name="next_plan" rows="2" 
                                  placeholder="What do you plan to do tomorrow..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Submit Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/workreports/my.blade.php ENDPATH**/ ?>