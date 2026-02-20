<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Resignation;
use Carbon\Carbon;
use DB;

class HrDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check if user exists and has proper data
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to access the dashboard.');
        }
        
        $branchId = $user->branch_id;
        $isSuperAdmin = $user->role === 'superadmin';
        $isAdmin = $user->role === 'admin';
        $isHR = $user->role === 'hr';
        
        // Allow admin, superadmin, and HR users
        if (!$isSuperAdmin && !$isAdmin && !$isHR) {
            abort(403, 'Unauthorized access to HR dashboard.');
        }

        $selectedDate = $request->get('date')
            ? Carbon::parse($request->get('date'))
            : Carbon::today();

        $month = $selectedDate->month;

        // Attendance Summary
        $todayPresent = Attendance::whereDate('attendance_date', $selectedDate)
            ->when(!$isSuperAdmin, function ($query) use ($branchId) {
                $query->whereHas('employee', fn($q) => $q->where('branch_id', $branchId));
            })
            ->where('status', 'Present')->count();

        $todayLeaves = Attendance::whereDate('attendance_date', $selectedDate)
            ->when(!$isSuperAdmin, function ($query) use ($branchId) {
                $query->whereHas('employee', fn($q) => $q->where('branch_id', $branchId));
            })
            ->where('status', 'On Leave')->count();

        $monthLeaves = Attendance::whereMonth('attendance_date', $month)
            ->when(!$isSuperAdmin, function ($query) use ($branchId) {
                $query->whereHas('employee', fn($q) => $q->where('branch_id', $branchId));
            })
            ->where('status', 'On Leave')->count();

        // Department-wise employee count
        $departmentCounts = Employee::select('department', DB::raw('COUNT(*) as total'))
            ->when(!$isSuperAdmin, fn($q) => $q->where('branch_id', $branchId))
            ->groupBy('department')->get();

        // Attendance last 7 days
        $sevenDaysAgo = $selectedDate->copy()->subDays(6)->startOfDay();

        $presentRaw = Attendance::where('status', 'Present')
            ->whereBetween('attendance_date', [$sevenDaysAgo, $selectedDate])
            ->when(!$isSuperAdmin, function ($query) use ($branchId) {
                $query->whereHas('employee', fn($q) => $q->where('branch_id', $branchId));
            })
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

        // Birthdays in current month
        $currentMonth = $selectedDate->format('m');
        $birthdays = Employee::when(!$isSuperAdmin, fn($q) => $q->where('branch_id', $branchId))
            ->whereMonth('dob', $currentMonth)
            ->get();

        // Leave Requests
        $leaveRequests = LeaveRequest::where('status', 'pending')
            ->when(!$isSuperAdmin, fn($q) => $q->whereHas('employee', fn($e) => $e->where('branch_id', $branchId)))
            ->count();

        // Resignations
        $resignations = Resignation::with('employee')
            ->where('status', 'pending')
            ->when(!$isSuperAdmin, fn($q) => $q->whereHas('employee', fn($e) => $e->where('branch_id', $branchId)))
            ->get();

        return view('dashboard.hr', compact(
            'todayLeaves',
            'monthLeaves',
            'todayPresent',
            'departmentCounts',
            'presentCounts',
            'selectedDate',
            'birthdays',
            'leaveRequests',
            'resignations'
        ));
    }

    public function viewRequests()
    {
        $user = auth()->user();
        $isSuperAdmin = $user->role === 'superadmin';
        $branchId = $user->branch_id;

        $leaveRequests = LeaveRequest::with('employee')
            ->when(!$isSuperAdmin, fn($q) => $q->whereHas('employee', fn($e) => $e->where('branch_id', $branchId)))
            ->latest()->get();

        $resignations = Resignation::with('employee')
            ->when(!$isSuperAdmin, fn($q) => $q->whereHas('employee', fn($e) => $e->where('branch_id', $branchId)))
            ->latest()->get();

        return view('hr.leave_resignations', compact('leaveRequests', 'resignations'));
    }

    public function updateLeaveStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);
        LeaveRequest::where('id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Leave status updated.');
    }

    public function updateResignationStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);
        Resignation::where('id', $id)->update(['status' => $request->status]);
        return back()->with('success', 'Resignation status updated.');
    }
}
