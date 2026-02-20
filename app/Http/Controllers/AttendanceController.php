<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;

class AttendanceController extends Controller
{
    /**
     * Display attendance calendar view.
     */
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $firstDay = Carbon::create($year, $month, 1);
        $daysInMonth = $firstDay->daysInMonth;

        $dates = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dates[] = Carbon::create($year, $month, $d)->toDateString();
        }

        $attendanceSummary = Attendance::selectRaw('attendance_date, status, COUNT(*) as total')
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->groupBy('attendance_date', 'status')
            ->get()
            ->groupBy('attendance_date')
            ->map(function ($group) {
                return [
                    'Present' => $group->where('status', 'Present')->sum('total'),
                    'Absent' => $group->where('status', 'Absent')->sum('total'),
                    'On Leave' => $group->where('status', 'On Leave')->sum('total'),
                ];
            })
            ->toArray();

        return view('attendance.index', compact('dates', 'attendanceSummary', 'month', 'year'));
    }

    /**
     * Show attendance marking form for a date.
     */
    public function mark($attendance_date)
    {
        $user = auth()->user();

$employees = Employee::query();

if (!$user->hasAnyRole(['admin','superadmin','director'])) {
    $employees->where('branch_id', $user->branch_id);
}

$employees = $employees->orderBy('name')->get();

        return view('attendance.mark', compact('employees', 'attendance_date'));
    }

    /**
     * Save submitted attendance records.
     */
    public function save(Request $request)
    {
        foreach ($request->attendance as $employee_id => $data) {
            Attendance::updateOrCreate(
                [
                    'employee_id' => $employee_id,
                    'attendance_date' => $request->attendance_date,
                ],
                [
                    'status' => $data['status'],
                    'in_time' => $data['in_time'] ?? null,
                    'out_time' => $data['out_time'] ?? null,
                    'reason' => $data['reason'] ?? null,
                ]
            );
        }

        // Redirect based on user role
        $user = auth()->user();
        $route = match($user->role) {
            'hr' => 'hr.attendance.index',
            'director' => 'director.attendance.index',
            default => 'attendance.index'
        };

        return redirect()->route($route)->with('success', 'Attendance saved successfully!');
    }

    /**
     * Show staff's own attendance records.
     */
    public function myAttendance(Request $request)
    {
        $user = auth()->user();
        $employee = Employee::where('name', $user->name)->first();
        
        if (!$employee) {
            return view('staff.attendance', [
                'attendances' => collect(),
                'summary' => []
            ]);
        }

        $month = $request->get('month', date('n'));
        $year = $request->get('year', date('Y'));

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->orderBy('attendance_date', 'desc')
            ->get();

        // Calculate summary
        $summary = [
            'present' => $attendances->where('status', 'Present')->count(),
            'half_day' => $attendances->where('status', 'Half Day')->count(),
            'wfh' => $attendances->where('status', 'Work From Home')->count(),
            'absent' => $attendances->where('status', 'Absent')->count(),
            'on_leave' => $attendances->where('status', 'On Leave')->count(),
            'late' => $attendances->where('status', 'Late')->count(),
        ];

        return view('staff.attendance', compact('attendances', 'summary'));
    }

    /**
     * List view for HR/Admin to see all staff attendance
     */
   public function list(Request $request)
{
    $user = auth()->user();
    $month = $request->get('month', date('n'));
    $year = $request->get('year', date('Y'));

    $query = Attendance::with('employee')
        ->whereMonth('attendance_date', $month)
        ->whereYear('attendance_date', $year);

    // 🔥 Branch restriction
    if (!$user->hasAnyRole(['admin','superadmin','director'])) {
        $query->whereHas('employee', function ($q) use ($user) {
            $q->where('branch_id', $user->branch_id);
        });
    }

    if ($request->filled('employee')) {
        $query->where('employee_id', $request->employee);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $attendances = $query->paginate(20);

    // Employee dropdown filter
    $employees = Employee::query();

    if (!$user->hasAnyRole(['admin','superadmin','director'])) {
        $employees->where('branch_id', $user->branch_id);
    }

    $employees = $employees->orderBy('name')->get();

    return view('attendance.list', compact('attendances','employees'));
}


    /**
     * Export attendance between selected date range.
     */
    public function export(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        if (!$from || !$to) {
            return back()->with('error', 'Please select a valid date range.');
        }

        return Excel::download(new AttendanceExport($from, $to), "Attendance_{$from}_to_{$to}.xlsx");
    }
}
