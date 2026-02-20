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
use App\Models\WorkReport;
use Carbon\Carbon;
use DB;

class BranchManagerController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $branchId = $user->branch_id;

        $selectedDate = $request->get('date')
            ? Carbon::parse($request->get('date'))
            : Carbon::today();

        $month = $selectedDate->month;

        // Get branch employees only
        $employees = Employee::where('branch_id', $branchId)->get();
        $employeeIds = $employees->pluck('id');

        // Attendance Summary for Branch
        $todayPresent = Attendance::whereDate('attendance_date', $selectedDate)
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'Present')->count();

        $todayLeaves = Attendance::whereDate('attendance_date', $selectedDate)
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'On Leave')->count();

        $monthLeaves = Attendance::whereMonth('attendance_date', $month)
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'On Leave')->count();

        // Department-wise employee count for this branch
        $departmentCounts = Employee::select('department', DB::raw('COUNT(*) as total'))
            ->where('branch_id', $branchId)
            ->groupBy('department')->get();

        // Attendance last 7 days for branch
        $sevenDaysAgo = $selectedDate->copy()->subDays(6)->startOfDay();

        $presentRaw = Attendance::where('status', 'Present')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('attendance_date', [$sevenDaysAgo, $selectedDate])
            ->selectRaw('DATE(attendance_date) as date, COUNT(*) as total')
            ->groupBy('date')->orderBy('date')->get()->keyBy('date');

        $presentCounts = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = $selectedDate->copy()->subDays($i)->toDateString();
            $presentCounts->push([
                'date' => $date,
                'total' => $presentRaw[$date]->total ?? 0
            ]);
        }

        // Birthdays in current month for branch
        $currentMonth = $selectedDate->format('m');
        $birthdays = Employee::where('branch_id', $branchId)
            ->whereMonth('dob', $currentMonth)
            ->get();

        // Leave Requests for branch
        $leaveRequests = LeaveRequest::where('status', 'pending')
            ->whereIn('employee_id', $employeeIds)
            ->latest()->get();

        // Resignations for branch
        $resignations = Resignation::where('status', 'pending')
            ->whereIn('employee_id', $employeeIds)
            ->latest()->get();

        // Recent work reports for branch
        $workReports = WorkReport::whereIn('employee_id', $employeeIds)
            ->latest()->take(10)->get();

        // Assigned work status for branch
        $assignedWorkStats = AssignWork::whereIn('employee_id', $employeeIds)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->get();

        return view('dashboard.branch_manager', compact(
            'todayLeaves',
            'monthLeaves',
            'todayPresent',
            'departmentCounts',
            'presentCounts',
            'selectedDate',
            'birthdays',
            'leaveRequests',
            'resignations',
            'workReports',
            'assignedWorkStats',
            'employees'
        ));
    }

    public function viewRequests()
    {
        $user = Auth::user();
        $branchId = $user->branch_id;
        $employeeIds = Employee::where('branch_id', $branchId)->pluck('id');

        $leaveRequests = LeaveRequest::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->latest()->get();

        $resignations = Resignation::with('employee')
            ->whereIn('employee_id', $employeeIds)
            ->latest()->get();

        return view('branch_manager.requests', compact('leaveRequests', 'resignations'));
    }

    public function updateLeaveStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);
        
        $leaveRequest = LeaveRequest::with('employee')->findOrFail($id);
        
        // Verify branch access
        if ($leaveRequest->employee->branch_id !== Auth::user()->branch_id) {
            abort(403, 'Unauthorized access to this request');
        }

        $leaveRequest->update(['status' => $request->status]);
        return back()->with('success', 'Leave status updated successfully.');
    }

    public function updateResignationStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);
        
        $resignation = Resignation::with('employee')->findOrFail($id);
        
        // Verify branch access
        if ($resignation->employee->branch_id !== Auth::user()->branch_id) {
            abort(403, 'Unauthorized access to this request');
        }

        $resignation->update(['status' => $request->status]);
        return back()->with('success', 'Resignation status updated successfully.');
    }
}
