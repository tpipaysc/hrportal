<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Branch;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use App\Models\AssignWork;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('branch', 'user');

$user = auth()->user();

if (!$user->hasAnyRole(['superadmin','admin','director'])) {
    $query->where('branch_id', $user->branch_id);
}


        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $employees = $query->paginate(10);

        return view('employee.index', compact('employees'));
    }

    public function home()
    {
        return view('dashboard.home');
    }

    public function create()
    {
        $branches = Branch::all();
        $roles = Role::all();
        return view('employee.create', compact('branches', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:10',
            'email' => 'required|string|email|max:255|unique:users,email',
            'designation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'joining_date' => 'required|date',
            'department' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'role' => 'required|exists:roles,name',
            'uan' => 'nullable|string|max:12',
            'pf' => 'nullable|string|max:12',
            'pan' => 'required|string|max:10',
            'dob' => 'required|string|max:255',
            'esic' => 'nullable|string|max:17',
            'paddress' => 'required|string|max:255',
            'caddress' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_no' => 'required|string|max:255',
            'ifsc' => 'required|string|max:11',
            'incentives' => 'nullable|numeric',
            'bonus' => 'nullable|numeric',
            'city_allowance' => 'nullable|numeric',
        ]);

    // 1. Create employee record
    $employee = Employee::create($validated);

    // 2. Extract first name (before first space)
    $firstName = \Illuminate\Support\Str::before($validated['name'], ' ');

    // 3. Create associated user and link employee_id
    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => \Illuminate\Support\Facades\Hash::make(Str::lower($request->mobile)),
        'role' => $validated['role'], // Keep for backward compatibility
        'employee_id' => $employee->id,
        'branch_id' => $validated['branch_id'],
    ]);

    // Assign Spatie role
    $role = Role::where('name', $validated['role'])->first();
    if ($role) {
        $user->assignRole($role);
        // Clear permission cache after assigning role
        Cache::forget(config('permission.cache.key'));
    }

    // Redirect based on user role
    $route = auth()->user()->role === 'hr' ? 'hr.employee.index' : 'employee.index';
    return redirect()->route($route)->with('success', 'Employee and user account created successfully!');
}

    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee.show', compact('employee'));
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $branches = Branch::all();
        $roles = Role::all();
        return view('employee.edit', compact('employee', 'branches', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:10',
            'email' => 'required|string|email|max:255',
            'designation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'joining_date' => 'required|date',
            'department' => 'required|string|max:255',
            'branch_id' => 'required|exists:branches,id',
            'uan' => 'nullable|string|max:12',
            'pf' => 'nullable|string|max:12',
            'pan' => 'required|string|max:10',
            'dob' => 'required|string|max:255',
            'esic' => 'nullable|string|max:17',
            'paddress' => 'required|string|max:255',
            'caddress' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_no' => 'required|string|max:255',
            'ifsc' => 'required|string|max:11',
            'incentives' => 'nullable|numeric',
            'bonus' => 'nullable|numeric',
            'city_allowance' => 'nullable|numeric',
        ]);

        $employee->update($validated);

        // Update associated user if exists
        if ($employee->user) {
            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'branch_id' => $validated['branch_id'],
            ]);
        }

        // Redirect based on user role
        $route = auth()->user()->role === 'hr' ? 'hr.employee.index' : 'employee.index';
        return redirect()->route($route)->with('success', 'Employee updated successfully!');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        
        // Delete associated user if exists
        if ($employee->user) {
            $employee->user->delete();
            // Clear permission cache after deleting user
            Cache::forget(config('permission.cache.key'));
        }
        
        $employee->delete();
        
        // Redirect based on user role
        $route = auth()->user()->role === 'hr' ? 'hr.employee.index' : 'employee.index';
        return redirect()->route($route)->with('success', 'Employee deleted successfully!');
    }
    
    public function assignWork($id)
{
    $employee = Employee::findOrFail($id);
    return view('employee.assign-work', compact('employee'));
}

public function storeAssignedWork(Request $request, $id)
{
    $request->validate([
        'work_date'    => 'required|date',
        'project_name' => 'required|string|max:255',
        'work_details' => 'required|string',
    ]);

    AssignWork::create([
        'employee_id'  => $id,
        'work_date'    => $request->work_date,
        'project_name' => $request->project_name,
        'work_details' => $request->work_details,
    ]);

    // Redirect based on user role
    $route = auth()->user()->role === 'hr' ? 'hr.employee.index' : 'employee.index';
    return redirect()->route($route)->with('success', 'Work assigned successfully.');
}

public function viewWork($id)
{
    $employee = Employee::with('assignedWorks')->findOrFail($id);

    return view('employee.view-work', compact('employee'));
}

}
