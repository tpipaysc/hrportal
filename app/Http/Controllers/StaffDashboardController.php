<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\LeaveRequest;
use App\Models\Resignation;
use App\Models\AssignWork;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
   public function index(Request $request)
{
    $user = Auth::user();

    // Safe employee lookup
    $employee = Employee::where('id', $user->employee_id)
        ->orWhere('email', $user->email)
        ->first();

    if (!$employee) {
        return view('dashboard.staff', [
            'employee' => null,
            'error' => 'Employee profile not found. Please contact administrator.'
        ]);
    }

    // --- Month handling (bulletproof) ---
    $monthInput = $request->input('month');
    $yearInput  = $request->input('year');

    if ($monthInput && preg_match('/^\d{4}-\d{1,2}$/', $monthInput)) {
        // 2025-1 or 2025-01
        $carbonMonth = Carbon::createFromFormat('Y-n', $monthInput);
    } else {
        // month + optional year
        $month = $monthInput ?: now()->month;
        $year  = $yearInput ?: now()->year;

        $carbonMonth = Carbon::createFromDate($year, $month, 1);
    }

    $month = $carbonMonth->month;
    $year  = $carbonMonth->year;

    // --- Attendance (same as API) ---
    $attendance = Attendance::where('employee_id', $employee->id)
        ->whereMonth('attendance_date', $month)
        ->whereYear('attendance_date', $year)
        ->orderBy('attendance_date', 'desc')
        ->get();

    // --- Payroll ---
    $payroll = Payroll::where('employee_id', $employee->id)
        ->where('month', $carbonMonth->format('Y-m'))
        ->first();

    // Birthdays
    $birthdays = Employee::whereMonth('dob', now()->month)->get();

    // Notifications
    $notifications = [];
    $notifications[] = "📅 Viewing data for: " . $carbonMonth->format('F Y');

    // Leave notifications
    $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
        ->whereIn('status', ['Approved', 'Rejected'])
        ->latest()
        ->take(5)
        ->get();

    foreach ($leaveRequests as $leave) {
        $notifications[] = "📝 Your leave request from {$leave->from_date} to {$leave->to_date} was <strong>{$leave->status}</strong>.";
    }

    // Resignation notifications
    $resignations = Resignation::where('employee_id', $employee->id)
        ->whereIn('status', ['Approved', 'Rejected'])
        ->latest()
        ->take(5)
        ->get();

    foreach ($resignations as $resignation) {
        $notifications[] = "📤 Your resignation dated {$resignation->resignation_date} was <strong>{$resignation->status}</strong>.";
    }

    // Tasks
    $pendingTasks = AssignWork::where('employee_id', $employee->id)->where('status', 'Pending')->get();
    $inProgressTasks = AssignWork::where('employee_id', $employee->id)->where('status', 'In Progress')->get();
    $completedTasks = AssignWork::where('employee_id', $employee->id)->where('status', 'Completed')->get();

    // Calendar (last 30 days)
    $calendarData = Attendance::where('employee_id', $employee->id)
        ->whereBetween('attendance_date', [
            Carbon::today()->subDays(29),
            Carbon::today()
        ])
        ->get()
        ->keyBy('attendance_date');

    return view('dashboard.staff', compact(
        'employee',
        'attendance',
        'payroll',
        'birthdays',
        'notifications',
        'month',
        'year',
        'calendarData',
        'pendingTasks',
        'inProgressTasks',
        'completedTasks'
    ));
}

}
