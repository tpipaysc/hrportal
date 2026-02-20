<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\AssignWork;
use App\Models\WorkReport;
use Carbon\Carbon;
use DB;

class AssistantManagerController extends Controller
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

        // Basic attendance summary for branch
        $todayPresent = Attendance::whereDate('attendance_date', $selectedDate)
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'Present')->count();

        $todayLeaves = Attendance::whereDate('attendance_date', $selectedDate)
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'On Leave')->count();

        // Team overview - limited permissions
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

        // Work reports for the team
        $workReports = WorkReport::whereIn('employee_id', $employeeIds)
            ->latest()->take(10)->get();

        // Assigned work overview
        $assignedWorkStats = AssignWork::whereIn('employee_id', $employeeIds)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->get();

        // Recent work assignments
        $recentAssignments = AssignWork::whereIn('employee_id', $employeeIds)
            ->with('employee')
            ->latest()->take(5)->get();

        return view('dashboard.assistant_manager', compact(
            'todayLeaves',
            'todayPresent',
            'departmentCounts',
            'presentCounts',
            'selectedDate',
            'workReports',
            'assignedWorkStats',
            'recentAssignments',
            'employees'
        ));
    }

    public function viewTeamWork()
    {
        $user = Auth::user();
        $branchId = $user->branch_id;
        $employeeIds = Employee::where('branch_id', $branchId)->pluck('id');

        $teamWork = AssignWork::whereIn('employee_id', $employeeIds)
            ->with('employee')
            ->latest()->get();

        return view('assistant_manager.team_work', compact('teamWork'));
    }

    public function updateWorkStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
            'notes' => 'nullable|string'
        ]);
        
        $work = AssignWork::with('employee')->findOrFail($id);
        
        // Verify branch access
        if ($work->employee->branch_id !== Auth::user()->branch_id) {
            abort(403, 'Unauthorized access to this work assignment');
        }

        $work->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Work status updated successfully.');
    }
}
