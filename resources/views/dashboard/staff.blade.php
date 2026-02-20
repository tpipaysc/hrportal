@extends('layouts.app')

@section('content')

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

    {{-- Title --}}
    <h2 class="section-title">Welcome, {{ $employee->name }} 👋</h2>

    {{-- Notifications --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white fw-semibold">
            🔔 Notifications
        </div>
        <div class="card-body">
            @if(!empty($notifications) && count($notifications))
                <ul class="task-list">
                    @foreach ($notifications as $note)
                        <li>• {!! $note !!}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No new notifications.</p>
            @endif
        </div>
    </div>


    {{-- Tasks Overview --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-semibold">
            📝 Task Overview
        </div>

        <div class="card-body row g-4">

            <div class="col-md-4">
                <h5 class="text-primary fw-bold mb-2">📌 Pending</h5>
                <ul class="task-list">
                    @forelse($pendingTasks as $task)
                        <li>{{ $task->work_details }} — <small>{{ $task->work_date }}</small></li>
                    @empty
                        <li class="text-muted">No pending tasks</li>
                    @endforelse
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="text-warning fw-bold mb-2">🕒 In Progress</h5>
                <ul class="task-list">
                    @forelse($inProgressTasks as $task)
                        <li>{{ $task->work_details }} — <small>{{ $task->work_date }}</small></li>
                    @empty
                        <li class="text-muted">No tasks in progress</li>
                    @endforelse
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="text-success fw-bold mb-2">✅ Completed</h5>
                <ul class="task-list">
                    @forelse($completedTasks as $task)
                        <li>{{ $task->work_details }} — <small>{{ $task->work_date }}</small></li>
                    @empty
                        <li class="text-muted">No completed tasks</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>


    {{-- Month Selector --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.dashboard') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select Month</label>
                    <input type="month" name="month" class="form-control"
                           value="{{ request('month', now()->format('Y-m')) }}">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">View</button>
                </div>
            </form>
        </div>
    </div>


    <div class="row g-4">

        {{-- Attendance --}}
       <div class="col-md-6">
    <div class="card shadow-sm h-100 border-primary">
        <div class="card-header bg-primary text-white fw-semibold">
            📅 Attendance — {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
        </div>
        <div class="card-body">
            <p><strong>Present:</strong> {{ $attendance->where('status','Present')->count() }}</p>
            <p><strong>Absent:</strong> {{ $attendance->where('status','Absent')->count() }}</p>
            <p><strong>Half Day:</strong> {{ $attendance->where('status','Half Day')->count() }}</p>
            <p><strong>Work From Home:</strong> {{ $attendance->where('status','Work From Home')->count() }}</p>
            <p><strong>On Leave:</strong> {{ $attendance->where('status','On Leave')->count() }}</p>
            <p><strong>Late:</strong> {{ $attendance->where('status','Late')->count() }}</p>
        </div>
    </div>
</div>


        {{-- Salary --}}
        <div class="col-md-6">
            <div class="card shadow-sm h-100 border-success">
                <div class="card-header bg-success text-white fw-semibold">
                    💰 Salary Details
                </div>
                <div class="card-body">
                    @if ($payroll)
                        <p><strong>Gross:</strong> ₹{{ number_format($payroll->gross_salary, 2) }}</p>
                        <p><strong>Net:</strong> ₹{{ number_format($payroll->net_salary, 2) }}</p>

                        <a href="{{ route('payroll.payslip', $payroll->id) }}"
                           target="_blank"
                           class="btn btn-outline-dark mt-2">
                            🖨️ Print Payslip
                        </a>
                    @else
                        <p class="text-danger">No payroll found for this month.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>


    {{-- Action Menu --}}
    <div class="card shadow-sm my-4">
        <div class="card-header bg-dark text-white fw-semibold">
            ⚙️ Quick Actions
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">

                <li class="list-group-item">
                    <a href="{{ route('staff.leave.request') }}" class="fw-semibold">
                        📝 Apply for Leave
                    </a>
                </li>

                <li class="list-group-item">
                    <a href="{{ route('staff.resignation.request') }}" class="fw-semibold">
                        📤 Submit Resignation
                    </a>
                </li>

            </ul>
        </div>
    </div>


    {{-- Birthdays --}}
    <div class="card shadow-sm mb-4 border-warning">
        <div class="card-header bg-warning fw-semibold">
            🎉 Birthdays This Month
        </div>
        <div class="card-body">
            @forelse ($birthdays as $b)
                <p>🎂 <strong>{{ $b->name }}</strong> — {{ \Carbon\Carbon::parse($b->dob)->format('d M') }}</p>
            @empty
                <p class="text-muted">No birthdays this month.</p>
            @endforelse
        </div>
    </div>


    {{-- Last 30 Days Calendar --}}
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-dark text-white fw-semibold">
            🗓️ Attendance (Last 30 Days)
        </div>

        <div class="card-body">
            <div class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-3 text-center">

                @for ($i = 0; $i < 30; $i++)
                    @php
                        $date = \Carbon\Carbon::today()->subDays(29 - $i)->format('Y-m-d');
                        $label = \Carbon\Carbon::parse($date)->format('d M (D)');
                        $status = $calendarData[$date]->status ?? 'N/A';

                        $color = match($status) {
                            'Present' => 'success',
                            'Leave' => 'warning',
                            default => 'secondary'
                        };
                    @endphp

                    <div class="col">
                        <div class="p-2 border rounded small">
                            <div class="fw-semibold">{{ $label }}</div>
                            <span class="badge bg-{{ $color }}">{{ $status }}</span>
                        </div>
                    </div>

                @endfor
            </div>
        </div>
    </div>

</div>
@endsection
