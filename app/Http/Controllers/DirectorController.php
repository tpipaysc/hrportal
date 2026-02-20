<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Branch;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\LeaveRequest;
use App\Models\Resignation;
use App\Models\WorkReport;
use App\Models\AssignWork;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DirectorController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get total counts
        $totalEmployees = Employee::count();
        $totalBranches = Branch::count();
        $today = Carbon::today();
        $todayPresent = Attendance::whereDate('attendance_date', $today)->where('status', 'present')->count();
        $pendingRequests = LeaveRequest::where('status', 'pending')->count() + Resignation::where('status', 'pending')->count();

        // Get branches overview
        $branches = Branch::with('employees')->get();

        // Get recent employees (limited to 10)
        $employees = Employee::with('user', 'branch')
            ->latest()
            ->take(10)
            ->get();

        // Get recent leave requests
        $recentLeaveRequests = LeaveRequest::with('employee')
            ->latest()
            ->take(5)
            ->get();

        // Get recent work reports
        $recentWorkReports = WorkReport::with('user.employee')
            ->latest()
            ->take(5)
            ->get();

        // Attendance data for the last 7 days (as Collection)
        $attendanceData = collect([]);
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $present = Attendance::whereDate('attendance_date', $date)->where('status', 'present')->count();
            $absent = Attendance::whereDate('attendance_date', $date)->where('status', 'absent')->count();
            
            $attendanceData->push([
                'date' => $date->format('M d'),
                'present' => $present,
                'absent' => $absent
            ]);
        }

        // Get roles for display
        $roles = \Spatie\Permission\Models\Role::with('users')->get();

        // Director-specific data
        $payrollSummary = Payroll::whereMonth('created_at', now()->month)->sum('net_salary');
        $employeeGrowth = Employee::whereMonth('created_at', now()->month)->count();

        return view('dashboard.director', compact(
            'totalEmployees',
            'totalBranches', 
            'todayPresent',
            'pendingRequests',
            'branches',
            'employees',
            'recentLeaveRequests',
            'recentWorkReports',
            'attendanceData',
            'roles',
            'payrollSummary',
            'employeeGrowth'
        ));
    }
}
