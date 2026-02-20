

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Admin Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary"><?php echo e(Auth::user()->name); ?></button>
            </div>
        </div>
    </div>

    <!-- Key Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Employees
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalEmployees ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Branches
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($totalBranches ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Today's Present
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($todayPresent ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Requests
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($pendingRequests ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Branches Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Branches Overview</h6>
                    <a href="<?php echo e(route('branches.index')); ?>" class="btn btn-primary btn-sm">Manage Branches</a>
                </div>
                <div class="card-body">
                    <?php if(isset($branches) && $branches->count() > 0): ?>
                        <div class="row">
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-4 mb-3">
                                <div class="card border-left-primary">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo e($branch->name); ?></h6>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt"></i> <?php echo e($branch->address ?? 'Address not set'); ?>

                                            </small>
                                        </p>
                                        <p class="card-text">
                                            <strong>Employees:</strong> <?php echo e($branch->employees->count() ?? 0); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No branches found. <a href="<?php echo e(route('branches.create')); ?>">Create first branch</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Management Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Employee Management</h6>
                    <div>
                        <a href="<?php echo e(route('employee.create')); ?>" class="btn btn-success btn-sm">
                            <i class="bi bi-person-plus"></i> Add Employee
                        </a>
                        <a href="<?php echo e(route('employee.index')); ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-list"></i> View All
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(isset($employees) && $employees->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Branch</th>
                                        <th>Department</th>
                                        <th>Join Date</th>
                                        <th>Salary</th>
                                        <!--<th>Status</th>-->
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $employees->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($employee->name); ?></td>
                                        <td><?php echo e($employee->email); ?></td>
                                        
                                           <td><?php echo e($employee->user ? ucfirst(str_replace('_', ' ', $employee->user->role)) : 'N/A'); ?></td>
                                        
                                        <td><?php echo e($employee->branch->name ?? 'N/A'); ?></td>
                                        <td><?php echo e(strtoupper($employee->department) ?? 'N/A'); ?></td>
                                        <td><?php echo e($employee->joining_date ? date('M d, Y', strtotime($employee->joining_date)) : 'N/A'); ?></td>
                                        <td>₹<?php echo e($employee->salary ?? 0); ?></td>
                                        <!--<td>-->
                                        <!--    <?php if($employee->status === 'active'): ?>-->
                                        <!--        <span class="badge badge-success">Active</span>-->
                                        <!--    <?php elseif($employee->status === 'inactive'): ?>-->
                                        <!--        <span class="badge badge-secondary">Inactive</span>-->
                                        <!--    <?php else: ?>-->
                                        <!--        <span class="badge badge-warning">Pending</span>-->
                                        <!--    <?php endif; ?>-->
                                        <!--</td>-->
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
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if($employees->count() > 10): ?>
                            <div class="text-center mt-3">
                                <a href="<?php echo e(route('employee.index')); ?>" class="btn btn-primary">View All Employees (<?php echo e($employees->count()); ?>)</a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted">No employees found. <a href="<?php echo e(route('employee.create')); ?>">Add first employee</a></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Overview -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Attendance Overview (Last 7 Days)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Attendance Summary</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Present Today</span>
                            <span class="badge badge-success"><?php echo e($todayPresent ?? 0); ?></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Absent Today</span>
                            <span class="badge badge-danger"><?php echo e($todayAbsent ?? 0); ?></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Work From Home</span>
                            <span class="badge badge-info"><?php echo e($todayWfh ?? 0); ?></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>On Leave</span>
                            <span class="badge badge-warning"><?php echo e($todayLeave ?? 0); ?></span>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-primary btn-sm">Manage Attendance</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role & Permission Management -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Role Management</h6>
                    <a href="<?php echo e(route('roles.index')); ?>" class="btn btn-primary btn-sm">Manage Roles</a>
                </div>
                <div class="card-body">
                    <?php if(isset($roles) && $roles->count() > 0): ?>
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo e(ucfirst($role->name)); ?></span>
                            <span class="badge badge-secondary"><?php echo e($role->users->count()); ?> users</span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <p class="text-muted">No roles found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Permission Management</h6>
                    <a href="<?php echo e(route('permissions.index')); ?>" class="btn btn-primary btn-sm">Manage Permissions</a>
                </div>
                <div class="card-body">
                    <p class="text-muted">Configure role-based permissions for different modules:</p>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success"></i> Branch Management</li>
                        <li><i class="bi bi-check-circle text-success"></i> Employee Management</li>
                        <li><i class="bi bi-check-circle text-success"></i> Attendance Tracking</li>
                        <li><i class="bi bi-check-circle text-success"></i> Payroll Management</li>
                        <li><i class="bi bi-check-circle text-success"></i> Leave & Resignation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6>Leave Requests</h6>
                            <?php if(isset($recentLeaveRequests) && $recentLeaveRequests->count() > 0): ?>
                                <?php $__currentLoopData = $recentLeaveRequests->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-2">
                                    <small>
                                        <strong><?php echo e($request->employee->name ?? 'Unknown'); ?></strong> 
                                        requested leave (<?php echo e($request->from_date); ?> to <?php echo e($request->to_date); ?>)
                                        <br>
                                        <span class="text-muted"><?php echo e($request->created_at->diffForHumans()); ?></span>
                                    </small>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-muted">No recent leave requests</p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4">
                            <h6>Work Reports</h6>
                            <?php if(isset($recentWorkReports) && $recentWorkReports->count() > 0): ?>
                                <?php $__currentLoopData = $recentWorkReports->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-2">
                                    <small>
                                        <strong><?php echo e($report->user->employee->name ?? ($report->user->name ?? 'Unknown')); ?></strong> 
                                        submitted work report
                                        <br>
                                        <span class="text-muted"><?php echo e($report->created_at->diffForHumans()); ?></span>
                                    </small>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <p class="text-muted">No recent work reports</p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4">
                            <h6>System Activities</h6>
                            <div class="mb-2">
                                <small>
                                    <strong>New employee registered</strong>
                                    <br>
                                    <span class="text-muted">2 hours ago</span>
                                </small>
                            </div>
                            <div class="mb-2">
                                <small>
                                    <strong>Payroll generated</strong>
                                    <br>
                                    <span class="text-muted">1 day ago</span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Attendance Chart
    const chartEl = document.getElementById('attendanceChart');
    if (chartEl) {
        const ctx = chartEl.getContext('2d');
        const attendanceChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Present',
                    data: [45, 42, 48, 46, 44, 35, 30],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1
                }, {
                    label: 'Absent',
                    data: [5, 8, 2, 4, 6, 15, 20],
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/emptpipaygroup/hrsoft/resources/views/dashboard/admin.blade.php ENDPATH**/ ?>