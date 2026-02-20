<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resignation;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResignationController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $employee = Employee::where('email', $user->email)->firstOrFail();
        
        return view('staff.resignation_request', compact('employee'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'resignation_date' => 'required|date',
            'reason' => 'required|string',
            'notice_period' => 'required|string',
        ]);

        $user = Auth::user();
        $employee = Employee::where('email', $user->email)->firstOrFail();

        Resignation::create([
            'employee_id' => $employee->id,
            'resignation_date' => $request->resignation_date,
            'reason' => $request->reason,
            'notice_period' => $request->notice_period,
            'status' => 'pending',
        ]);

        return redirect()->route('staff.dashboard')->with('success', 'Resignation request submitted successfully.');
    }

    // Admin/HR methods for viewing resignations
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role === 'superadmin';
        $branchId = $user->branch_id;

        $resignations = Resignation::with('employee')
            ->when(!$isSuperAdmin, function ($query) use ($branchId) {
                $query->whereHas('employee', function ($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                });
            })
            ->latest()->get();

        return view('hr.resignations', compact('resignations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);

        $user = Auth::user();
        $isSuperAdmin = $user->role === 'superadmin';
        $branchId = $user->branch_id;

        $resignation = Resignation::with('employee')->findOrFail($id);

        // Check permissions
        if (!$isSuperAdmin && $resignation->employee->branch_id !== $branchId) {
            abort(403, 'Unauthorized access to this resignation');
        }

        $resignation->update(['status' => $request->status]);

        return back()->with('success', 'Resignation status updated successfully.');
    }
}
