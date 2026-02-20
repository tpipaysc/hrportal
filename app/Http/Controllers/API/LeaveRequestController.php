<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Facades\Validator;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use App\Models\Employee;
class LeaveRequestController extends Controller
{
    
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
        'reason' => 'required|string',
        'leave_type' => 'required|in:full_day,half_day,work_from_home',
        'half_day_period' => 'nullable|in:morning,afternoon',
        'work_location' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Half-day validation
    if ($request->leave_type === 'half_day' && !$request->half_day_period) {
        return response()->json([
            'status' => false,
            'message' => 'Half day period is required',
        ], 422);
    }

  
    $leave = LeaveRequest::create([
        'employee_id' => auth()->user()->employee_id,
        'from_date' => $request->from_date,
        'to_date' => $request->to_date,
        'reason' => $request->reason,
        'leave_type' => $request->leave_type,
        'half_day_period' => $request->leave_type === 'half_day' ? $request->half_day_period : null,
        'work_location' => $request->leave_type === 'work_from_home' ? $request->work_location : null,
        'status' => 'Pending',
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Leave request submitted successfully',
        'data' => $leave,
    ], 201);
}

public function index(Request $request)
{
    $leaves = LeaveRequest::where('employee_id', auth()->user()->employee_id)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'Leave requests fetched successfully',
        'data' => $leaves
    ], 200);
}


public function staffHolidays(Request $request)
{
    $year = $request->get('year', date('Y'));
    $type = $request->get('type');

    $query = Holiday::forYear($year)
        ->orderBy('holiday_date', 'asc');

    if ($type) {
        $query->where('holiday_type', $type);
    }

    $holidays = $query->get();

    return response()->json([
        'status' => true,
        'message' => 'Holidays fetched successfully',
        'year' => $year,
        'data' => $holidays
    ], 200);
}

public function currentMonthBirthdays(Request $request)
{
    $month = now()->month;

    $birthdays = Employee::whereMonth('dob', $month)
        ->select('id', 'name', 'dob') // adjust fields as needed
        ->orderByRaw('DAY(dob) ASC')
        ->get();

    return response()->json([
        'status' => true,
        'message' => 'Birthdays fetched successfully',
        'month' => now()->format('F'),
        'data' => $birthdays
    ], 200);
}
}