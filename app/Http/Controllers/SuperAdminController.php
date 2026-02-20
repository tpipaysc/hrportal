<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\AssignWork;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Resignation;
use App\Models\LeaveRequest;
use App\Models\Branch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    // --------------------------
    // Dashboard
    // --------------------------
    public function index()
    {
        // Total Employees
        $totalEmployees = Employee::count();

        // Total Branches
        $totalBranches = Branch::count();

        // Today's Attendance Statistics
        $todayPresent = Attendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'Present')->count();
        $todayAbsent = Attendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'Absent')->count();
        $todayWfh = Attendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'Work From Home')->count();
        $todayLeave = Attendance::whereDate('attendance_date', Carbon::today())
            ->where('status', 'On Leave')->count();

        // Pending Requests
        $pendingRequests = LeaveRequest::where('status', 'pending')->count() + 
                          Resignation::where('status', 'pending')->count();

        // Branches with employees
        $branches = Branch::with('employees')->get();

        // Employees with user roles and branch information
        $employees = Employee::with(['user', 'branch'])->latest()->get();

        // Roles data
        $roles = \Spatie\Permission\Models\Role::with('users')->get();

        // Recent Leave Requests
        $recentLeaveRequests = LeaveRequest::with('employee')
            ->latest()->take(5)->get();

        // Recent Work Reports
        $recentWorkReports = \App\Models\WorkReport::with('user.employee')
            ->latest()->take(5)->get();

        // Total Departments
        $totalDepartments = Employee::distinct('department')->count('department');

        // Projects with status
        $projects = AssignWork::select('project_name', 'status', \DB::raw('COUNT(*) as total'))
                    ->groupBy('project_name', 'status')
                    ->get()
                    ->groupBy('project_name');

        // Salary Paid Month-wise (fixed for strict MySQL)
        $salaryMonthWise = Payroll::select(
                \DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                \DB::raw('SUM(net_salary) as total_paid')
            )
            ->groupBy(\DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->orderBy(\DB::raw('DATE_FORMAT(created_at, "%Y-%m")'), 'asc')
            ->get();

        // Attendance Trend (Last 7 Days)
        $attendanceTrend = Attendance::select(
                \DB::raw('attendance_date'),
                \DB::raw('COUNT(CASE WHEN status = "present" THEN 1 END) as present'),
                \DB::raw('COUNT(CASE WHEN status = "absent" THEN 1 END) as absent')
            )
            ->where('attendance_date', '>=', Carbon::now()->subDays(7))
            ->groupBy('attendance_date')
            ->orderBy('attendance_date', 'asc')
            ->get();

        // Resignations
        $resignations = Resignation::count();

        // Leave Requests
        $leaves = LeaveRequest::count();

        return view('dashboard.admin', compact(
            'totalEmployees', 'totalBranches', 'totalDepartments', 'projects', 
            'salaryMonthWise', 'attendanceTrend', 'resignations', 'leaves',
            'todayPresent', 'todayAbsent', 'todayWfh', 'todayLeave',
            'pendingRequests', 'branches', 'employees', 'roles',
            'recentLeaveRequests', 'recentWorkReports'
        ));
    }

    // --------------------------
    // Assign HR to Branch
    // --------------------------
    public function assignHR()
    {
        $branches = Branch::all();
        $hrs = User::where('role', 'hr')->get();

        return view('superadmin.assign-hr', compact('branches', 'hrs'));
    }

    public function storeHR(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $user = User::find($request->user_id);
        $user->branch_id = $request->branch_id;
        $user->save();

        return back()->with('success', 'HR assigned to branch successfully.');
    }
}
