<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $employee = Employee::where('id', $user->employee_id)->first();

        return view('employee.profile_edit', compact('user', 'employee'));
    }

 public function update(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'designation' => 'nullable|string|max:255',
        'mobile'      => 'nullable|string|max:20',
        'email'       => 'required|email',
        'dob'         => 'nullable|date',
        'paddress'    => 'nullable|string',
        'caddress'    => 'nullable|string',
        'new_password' => 'nullable|min:6',
        'confirm_password' => 'same:new_password',
    ]);

    $user = Auth::user();
   $employee = Employee::findOrFail($user->employee_id);


    // UPDATE BASIC INFO (USER)
    $user->name = $request->name;
    $user->email = $request->email;

    // CHANGE PASSWORD IF REQUESTED
    if ($request->filled('current_password') || $request->filled('new_password')) {

        if (!\Hash::check($request->current_password, $user->password)) {
            return back()->with('password_error', 'Current password is incorrect.');
        }

        $user->password = bcrypt($request->new_password);
    }

    $user->save();

    // UPDATE EMPLOYEE TABLE
    $employee->update([
        'name'       => $request->name,
        'designation'=> $request->designation,
        'mobile'     => $request->mobile,
        'dob'        => $request->dob,
        'paddress'   => $request->paddress,
        'caddress'   => $request->caddress,
    ]);

    return back()->with('success', 'Profile updated successfully');
}


}
