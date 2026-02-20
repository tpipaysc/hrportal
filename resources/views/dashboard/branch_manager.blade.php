@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Branch Manager Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary">{{ Auth::user()->name }}</button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Today's Present
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayPresent }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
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
                                Today's Leave
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayLeaves }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-times fa-2x text-gray-300"></i>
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
                                Monthly Leaves
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $monthLeaves }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $leaveRequests->count() + $resignations->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Distribution Chart -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Attendance Trend (Last 7 Days)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Department Distribution</h6>
                </div>
                <div class="card-body">
                    @foreach($departmentCounts as $dept)
                    <div class="mb-2">
                        <strong>{{ $dept->department }}</strong>: {{ $dept->total }} employees
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pending Leave Requests</h6>
                </div>
                <div class="card-body">
                    @forelse($leaveRequests->take(5) as $leave)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-warning">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ $leave->from_date }} - {{ $leave->to_date }}</div>
                            <strong>{{ $leave->employee->name }}</strong>
                            <div class="small text-gray-500">{{ $leave->reason }}</div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No pending leave requests</p>
                    @endforelse
                    <a href="{{ route('branch_manager.requests') }}" class="btn btn-primary btn-sm">View All Requests</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Work Reports</h6>
                </div>
                <div class="card-body">
                    @forelse($workReports->take(5) as $report)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-info">
                                <i class="fas fa-file-alt text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ $report->created_at->format('M d, Y') }}</div>
                            <strong>{{ $report->employee->name }}</strong>
                            <div class="small text-gray-500">{{ Str::limit($report->report, 50) }}</div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No recent work reports</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Birthdays -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Birthdays This Month</h6>
                </div>
                <div class="card-body">
                    @forelse($birthdays as $birthday)
                    <div class="col-md-3 d-inline-block text-center mb-3">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <i class="fas fa-birthday-cake fa-2x text-primary mb-2"></i>
                                <div class="font-weight-bold">{{ $birthday->name }}</div>
                                <div class="text-xs text-gray-500">{{ $birthday->dob->format('M d') }}</div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">No birthdays this month</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Attendance Chart
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($presentCounts->pluck('date')->map(function($date) { return date('M d', strtotime($date)); })) !!},
            datasets: [{
                label: 'Present',
                data: {!! json_encode($presentCounts->pluck('total')) !!},
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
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
</script>
@endsection
