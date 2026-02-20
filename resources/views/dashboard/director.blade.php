@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary">
            <i class="bi bi-building me-2"></i>Director Dashboard
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                </button>
            </div>
        </div>
    </div>

    <!-- Executive Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Workforce
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEmployees ?? 0 }}</div>
                            <div class="text-xs text-muted">+{{ $employeeGrowth ?? 0 }} this month</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-info"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBranches ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Attendance Rate
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEmployees > 0 ? round(($todayPresent / $totalEmployees) * 100, 1) : 0 }}%</div>
                            <div class="text-xs text-muted">{{ $todayPresent ?? 0 }} present today</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-primary"></i>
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
                                Pending Approvals
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingRequests ?? 0 }}</div>
                            <div class="text-xs text-muted">Requests awaiting</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Executive Overview Section -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-info text-white">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-graph-up me-2"></i>Attendance Trends (Last 7 Days)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="directorAttendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-success text-white">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-cash-stack me-2"></i>Monthly Overview
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h4 class="text-success">${{ number_format($payrollSummary ?? 0) }}</h4>
                        <small class="text-muted">Total Payroll This Month</small>
                    </div>
                    
                    <hr>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-primary">{{ $employeeGrowth ?? 0 }}</h5>
                                <small class="text-muted">New Hires</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <h5 class="text-info">{{ $todayPresent ?? 0 }}</h5>
                                <small class="text-muted">Present Today</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('director.payroll.index') }}" class="btn btn-success btn-sm">
                            <i class="bi bi-eye"></i> View Payroll
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Branch Performance Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-secondary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-geo-alt me-2"></i>Branch Performance Overview
                    </h6>
                    <a href="{{ route('director.employee.index') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-people"></i> View All Employees
                    </a>
                </div>
                <div class="card-body">
                    @if(isset($branches) && $branches->count() > 0)
                        <div class="row">
                            @foreach($branches as $branch)
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="card border-left-info h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $branch->name }}</h6>
                                            <span class="badge badge-info">{{ $branch->employees->count() }} employees</span>
                                        </div>
                                        <p class="card-text text-muted small">
                                            <i class="bi bi-geo-alt"></i> {{ $branch->address ?? 'Address not set' }}
                                        </p>
                                        
                                        <div class="row text-center mt-3">
                                            <div class="col-6">
                                                <div class="border-end">
                                                    <h6 class="text-success mb-0">{{ $branch->employees->where('status', 'active')->count() }}</h6>
                                                    <small class="text-muted">Active</small>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <h6 class="text-warning mb-0">{{ $branch->employees->where('status', 'inactive')->count() }}</h6>
                                                <small class="text-muted">Inactive</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No branches found. <a href="{{ route('branches.create') }}">Create first branch</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Reports -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-list-task me-2"></i>Recent Activities
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Leave Requests</h6>
                            @if(isset($recentLeaveRequests) && $recentLeaveRequests->count() > 0)
                                @foreach($recentLeaveRequests->take(3) as $request)
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-calendar-check text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <small>
                                            <strong>{{ $request->employee->name ?? 'Unknown' }}</strong><br>
                                            <span class="text-muted">{{ $request->from_date }} to {{ $request->to_date }}</span><br>
                                            <span class="badge badge-{{ $request->status == 'pending' ? 'warning' : ($request->status == 'approved' ? 'success' : 'danger') }}">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        </small>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No recent leave requests</p>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-success">Work Reports</h6>
                            @if(isset($recentWorkReports) && $recentWorkReports->count() > 0)
                                @foreach($recentWorkReports->take(3) as $report)
                                <div class="d-flex mb-2">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success rounded-circle" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-file-text text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <small>
                                            <strong>{{ $report->user->employee->name ?? ($report->user->name ?? 'Unknown') }}</strong><br>
                                            <span class="text-muted">{{ Str::limit($report->description ?? 'No description', 30) }}</span><br>
                                            <span class="text-muted">{{ $report->created_at->diffForHumans() }}</span>
                                        </small>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No recent work reports</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-gear me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('director.employee.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-people"></i> View All Employees
                        </a>
                        <a href="{{ route('director.attendance.index') }}" class="btn btn-outline-info btn-sm">
                            <i class="bi bi-calendar-check"></i> View Attendance
                        </a>
                        <a href="{{ route('director.payroll.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-cash-stack"></i> View Payroll
                        </a>
                        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-shield-check"></i> Manage Permissions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Overview -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-dark">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="bi bi-person-badge me-2"></i>Role Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @if(isset($roles) && $roles->count() > 0)
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-md-2 col-6 mb-3">
                                <div class="text-center">
                                    <div class="mb-2">
                                        <div class="bg-primary rounded-circle mx-auto" style="width: 48px; height: 48px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-person text-white"></i>
                                        </div>
                                    </div>
                                    <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</h6>
                                    <span class="badge badge-primary">{{ $role->users->count() }} users</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No roles found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Director-specific Attendance Chart
    const directorChartEl = document.getElementById('directorAttendanceChart');
    if (directorChartEl) {
        const directorCtx = directorChartEl.getContext('2d');
        const directorAttendanceChart = new Chart(directorCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($attendanceData->pluck('date')) !!},
                datasets: [{
                    label: 'Present',
                    data: {!! json_encode($attendanceData->pluck('present')) !!},
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Absent',
                    data: {!! json_encode($attendanceData->pluck('absent')) !!},
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
</script>
@endsection
