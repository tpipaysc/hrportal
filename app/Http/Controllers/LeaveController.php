<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;

class LeaveController extends Controller
{
    public function create()
    {
        // Get all leave requests for the current user
        $leaveRequests = LeaveRequest::where('employee_id', auth()->user()->employee_id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('staff.leave_request', compact('leaveRequests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'reason' => 'required|string',
            'leave_type' => 'required|in:full_day,half_day,work_from_home',
            'half_day_period' => 'nullable|in:morning,afternoon',
            'work_location' => 'nullable|string|max:255',
        ]);

        // Additional validation for half day leaves
        if ($request->leave_type === 'half_day' && !$request->half_day_period) {
            return back()->withErrors(['half_day_period' => 'Please select morning or afternoon for half day leave.'])->withInput();
        }

        // Additional validation for work from home
        if ($request->leave_type === 'work_from_home' && !$request->work_location) {
            return back()->withErrors(['work_location' => 'Please provide work location details.'])->withInput();
        }

        LeaveRequest::create([
            'employee_id' => auth()->user()->employee_id,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'reason' => $request->reason,
            'leave_type' => $request->leave_type,
            'half_day_period' => $request->leave_type === 'half_day' ? $request->half_day_period : null,
            'work_location' => $request->leave_type === 'work_from_home' ? $request->work_location : null,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Display a listing of leave requests
     */
    public function index()
    {
        $leaveRequests = LeaveRequest::where('employee_id', auth()->user()->employee_id)
            ->with('employee')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('staff.leave_history', compact('leaveRequests'));
    }

    /**
     * Approve or reject leave request (for HR/Managers)
     */
    public function approve($id, $status)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        
        if (!in_array($status, ['Approved', 'Rejected'])) {
            return back()->with('error', 'Invalid status.');
        }

        $leaveRequest->update(['status' => $status]);

        return back()->with('success', "Leave request {$status} successfully.");
    }
}
