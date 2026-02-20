<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Exception;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\User;
use App\Models\HrPolicy;
use Carbon\Carbon;
use App\Models\WorkReport;
use App\Models\CheckinCheckout;
use App\Models\AssignWork;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use App\Models\Resignation;
use Illuminate\Support\Facades\Log;
use App\Models\AppointmentLetter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AttandanceController extends Controller
{
  public function myAttendance(Request $request)
{
    try {
        $user = auth()->user();

        // Allow only staff
        if ($user->role !== 'staff') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        // If employee_id not assigned
        if (!$user->employee_id) {
            return response()->json([
                'status' => true,
                'message' => 'No attendance found',
                'month' => now()->month,
                'year' => now()->year,
                'total_days' => 0,
                'summary' => [
                    'present' => 0,
                    'absent' => 0,
                    'half_day' => 0,
                    'wfh' => 0,
                    'on_leave' => 0,
                    'late' => 0,
                ],
                'data' => []
            ], 200);
        }

        // Read month & year from Postman
        $month = $request->query('month', now()->month);
        $year  = $request->query('year', now()->year);

        // Fetch attendance
        $attendances = Attendance::where('employee_id', $user->employee_id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->orderBy('attendance_date', 'desc')
            ->get([
                'attendance_date',
                'status',
                'in_time',
                'out_time',
                'reason',
            ]);

        // Correct summary calculation
        $summary = [
            'present'   => $attendances->where('status', 'Present')->count(),
            'absent'    => $attendances->where('status', 'Absent')->count(),
            'half_day'  => $attendances->where('status', 'Half Day')->count(),
            'wfh'       => $attendances->where('status', 'Work From Home')->count(),
            'on_leave'  => $attendances->where('status', 'On Leave')->count(),
            'late'      => $attendances->where('status', 'Late')->count(),
        ];

        return response()->json([
            'status' => true,
            'message' => 'Attendance fetched successfully',
            'month' => (int) $month,
            'year' => (int) $year,
            'total_days' => $attendances->count(),
            'summary' => $summary,
            'data' => $attendances,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}



public function updateProfile(Request $request)
{
    try {
        $request->validate([
            'name'              => 'required|string|max:255',
            'designation'       => 'nullable|string|max:255',
            'mobile'            => 'nullable|string|max:20',
            'email'             => 'required|email',
            'dob'               => 'nullable|date',
            'paddress'          => 'nullable|string',
            'caddress'          => 'nullable|string',
           
        ]);

        $user = Auth::user();

        $employee = Employee::where('id', $user->employee_id)->first();
        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found',
            ], 404);
        }

        // ✅ UPDATE USER
        $user->name  = $request->name;
        $user->email = $request->email;

       
        $user->save();

        // ✅ UPDATE EMPLOYEE (ONLY PROVIDED FIELDS)
        $employeeData = array_filter([
            'name'        => $request->name,
            'designation' => $request->designation,
            'mobile'      => $request->mobile,
            'dob'         => $request->dob,
            'paddress'    => $request->paddress,
            'caddress'    => $request->caddress,
        ], function ($value) {
            return !is_null($value);
        });

        $employee->update($employeeData);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'user' => $employeeData
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $e->errors(),
        ], 422);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(), // remove in production
        ], 500);
    }
}

public function getProfile(Request $request)
{
    try {
        $user = Auth::user();

        // Staff only (optional but recommended)
        if ($user->role !== 'staff') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized access',
            ], 403);
        }

        $employee = Employee::where('id', $user->employee_id)->first();

        if (!$employee) {
            return response()->json([
                'status' => false,
                'message' => 'Employee not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Profile fetched successfully',
            'data' => [
                // USER TABLE
                'name'        => $user->name,
                'email'       => $user->email,
                'role'        => $user->role,

                // EMPLOYEE TABLE
                'designation' => $employee->designation,
                'mobile'      => $employee->mobile,
                'dob'         => $employee->dob,
                'paddress'    => $employee->paddress,
                'caddress'    => $employee->caddress,
                'employee_id' => $employee->id,
            ],
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            // 'error' => $e->getMessage(), // hide in production
        ], 500);
    }
}

public function logout(Request $request)
{
    try {
        $user = Auth::user();

        // ✅ Revoke current access token only
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Something went wrong',
            // 'error' => $e->getMessage(), // hide in production
        ], 500);
    }
}


public function myReports(Request $request)
    {
        $reports = WorkReport::where('user_id', Auth::id())
            ->orderBy('report_date', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'My work reports fetched successfully',
            'data' => $reports
        ], 200);
    }
public function myAssignedWork(Request $request)
{
    $works = AssignWork::where(
            'employee_id',
            auth()->user()->employee_id
        )
        ->orderBy('work_date', 'desc') // latest first
        ->get();

    return response()->json([
        'status'  => true,
        'message' => 'Assigned work list fetched successfully',
        'data'    => $works
    ], 200);
}

public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string',
        'notes'  => 'nullable|string',
    ]);

    $work = AssignWork::findOrFail($id);

    // Allow only their own assigned work
    if ($work->employee_id !== auth()->user()->employee_id) {
        return response()->json([
            'status'  => false,
            'message' => 'Unauthorized access'
        ], 403);
    }

    // Update assigned work
    $work->status = $request->status;
    $work->notes  = $request->notes;
    $work->save();

    $reportCreated = false;

    // --- AUTO CREATE WORK REPORT IF COMPLETED ---
    if ($request->status === 'Completed') {

        $exists = \App\Models\WorkReport::where('user_id', auth()->id())
            ->where('report_date', $work->work_date)
            ->where('tasks_done', $work->work_details)
            ->first();

        if (!$exists) {
            \App\Models\WorkReport::create([
                'user_id'      => auth()->id(),
                'report_date'  => $work->work_date,
                'tasks_done'   => $work->work_details,
                'issues'       => $request->notes ?? '',
                'next_plan'    => 'Task completed successfully',
                'project_name' => $work->project_name,
            ]);

            $reportCreated = true;
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Work updated successfully',
        'data' => [
            'work_id' => $work->id,
            'status'  => $work->status,
            'notes'   => $work->notes,
            'work_report_created' => $reportCreated
        ]
    ], 200);
}

public function store(Request $request)
{
    $request->validate([
        'tasks_done'    => 'required|string',
        'project_name' => 'nullable|string|max:255',
        'issues'       => 'nullable|string',
        'next_plan'    => 'nullable|string',
    ]);

    $today = now()->toDateString();

    $already = WorkReport::where('user_id', Auth::id())
        ->where('report_date', $today)
        ->exists();

    if ($already) {
        return response()->json([
            'success' => false,
            'message' => 'You already submitted today’s report.'
        ], 409);
    }

    $report = WorkReport::create([
        'user_id'       => Auth::id(),
        'report_date'   => $today,
        'project_name' => $request->project_name,
        'tasks_done'   => $request->tasks_done,
        'issues'       => $request->issues,
        'next_plan'    => $request->next_plan,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Work report submitted successfully.',
        'data'    => $report
    ], 201);
}


public function changePassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'current_password' => 'nullable|string',
        'new_password'     => 'nullable|string|min:6',
        'confirm_password' => 'nullable|same:new_password',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors(),
        ], 422);
    }

    // All fields empty check
    if (
        !$request->current_password &&
        !$request->new_password &&
        !$request->confirm_password
    ) {
        return response()->json([
            'status' => false,
            'message' => 'Please provide password details',
        ], 400);
    }

    $user = auth()->user();

    // Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Current password is incorrect',
        ], 401);
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Password changed successfully',
    ], 200);
}

 public function myDocuments(Request $request)
    {
        $employeeId = $request->user()->employee->id;

        $documents = AppointmentLetter::where('employee_id', $employeeId)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($letter) {
                return [
                    'id' => $letter->id,
                    'type' => $letter->type,
                    'type_label' => ucfirst($letter->type) . ' Letter',
                    'title' => $letter->title,
                    'description' => $letter->description,
                    'date' => $letter->created_at->format('d M Y'),
                    'pdf_url' => asset('storage/' . $letter->pdf_path),
                ];
            });

        return response()->json([
            'success' => true,
            'documents' => $documents
        ]);
    }
    
     public function hrPolicy(Request $request)
    {
        $query = HrPolicy::where('status', 'active');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('policy_category', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $policies = $query->orderBy('created_at', 'desc')->get()->map(function ($policy) {
            return [
                'id' => $policy->id,
                'title' => $policy->title,
                'description' => $policy->description,
                'category' => $policy->policy_category,
                'category_label' => HrPolicy::getCategories()[$policy->policy_category] ?? 'Policy',
                'effective_date' => $policy->effective_date,
                'expiry_date' => $policy->expiry_date,
                'pdf_url' => asset('storage/' . $policy->pdf_path),
                'updated_at' => $policy->updated_at->format('d M Y'),
            ];
        });

        return response()->json([
            'success' => true,
            'policies' => $policies
        ]);
    }
    
    public function resignationstore(Request $request)
    {
        $request->validate([
            'resignation_date' => 'required|date',
            'last_working_date' => 'required|date|after_or_equal:resignation_date',
            'notice_period' => 'required|integer',
            'manager_name' => 'required|string',
            'employee_name' => 'required|string',
            'department' => 'required|string',
            'designation' => 'required|string',
            'reason' => 'required|string',
            'handover_details' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $user = $request->user();
        $employee = $user->employee;

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('resignations', 'public');
        }

        $resignation = Resignation::create([
            'employee_id' => $employee->id,
            'employee_name' => $request->employee_name,
            'department' => $request->department,
            'designation' => $request->designation,
            'email' => $user->email,
            'resignation_date' => $request->resignation_date,
            'last_working_date' => $request->last_working_date,
            'notice_period' => $request->notice_period,
            'manager_name' => $request->manager_name,
            'reason' => $request->reason,
            'handover_details' => $request->handover_details,
            'attachment' => $filePath,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Resignation submitted successfully',
            'resignation' => $resignation
        ]);
    }

    public function myResignation(Request $request)
    {
        $employeeId = $request->user()->employee->id;

        $resignation = Resignation::where('employee_id', $employeeId)->latest()->first();

        if (!$resignation) {
            return response()->json(['message' => 'No resignation found'], 404);
        }

        return response()->json([
            'id' => $resignation->id,
            'status' => $resignation->status,
            'resignation_date' => $resignation->resignation_date,
            'last_working_date' => $resignation->last_working_date,
            'notice_period' => $resignation->notice_period,
            'manager_name' => $resignation->manager_name,
            'reason' => $resignation->reason,
            'handover_details' => $resignation->handover_details,
            'attachment' => $resignation->attachment 
                ? asset('storage/'.$resignation->attachment)
                : null
        ]);
    }
    
     public function certificate(Request $request)
    {
        $employeeId = $request->user()->employee_id;

        if (!$employeeId) {
            return response()->json([
                'status' => false,
                'message' => 'No employee linked'
            ], 403);
        }

        $docs = Certificate::where('employee_id', $employeeId)
            ->where('type', 'staff_document')
            ->latest()
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'document_name' => $d->doc_label,
                    'file_url' => url('storage/'.$d->file_path),
                    'uploaded_at' => $d->created_at->toDateTimeString(),
                ];
            });

        return response()->json([
            'status' => true,
            'documents' => $docs
        ]);
    }


    // ✅ POST — upload document
    public function certificatestore(Request $request)
    {
        $request->validate([
            'doc_label' => 'required|string|max:255',
            'doc_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        $employeeId = $request->user()->employee_id;

        if (!$employeeId) {
            return response()->json([
                'status' => false,
                'message' => 'No employee linked'
            ], 403);
        }

        $path = $request->file('doc_file')
            ->store('certificate_docs', 'public');

        $doc = Certificate::create([
            'employee_id' => $employeeId,
            'type' => 'staff_document',
            'doc_label' => $request->doc_label,
            'file_path' => $path,
            'generated_by' => $request->user()->id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Document uploaded',
            'data' => [
                'id' => $doc->id,
                'file_url' => url('storage/'.$path)
            ]
        ]);
    }
    
    public function destroy(Request $request, $id)
{
    $employeeId = $request->user()->employee_id;

    if (!$employeeId) {
        return response()->json([
            'status' => false,
            'message' => 'No employee linked'
        ], 403);
    }

    $doc = Certificate::where('id', $id)
        ->where('employee_id', $employeeId)
        ->where('type', 'staff_document')
        ->first();

    if (!$doc) {
        return response()->json([
            'status' => false,
            'message' => 'Document not found'
        ], 404);
    }

    // ✅ delete file from storage
    if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
        Storage::disk('public')->delete($doc->file_path);
    }

    // ✅ delete DB row
    $doc->delete();

    return response()->json([
        'status' => true,
        'message' => 'Document deleted successfully'
    ]);
}


public function checkinCheckout(Request $request)
{
    try {

        $request->validate([
            'type' => 'required|in:checkin,checkout'
        ]);

        $userId = auth()->id();

        // Get today's attendance
        $attendance = CheckinCheckout::where('user_id', $userId)
            ->whereDate('checkin', Carbon::today())
            ->first();

        // ✅ CHECK-IN
        if ($request->type === 'checkin') {

            if ($attendance) {
                return response()->json([
                    'status' => false,
                    'message' => 'Already checked in today'
                ], 400);
            }

            CheckinCheckout::create([
                'user_id' => $userId,
                'checkin' => Carbon::now()
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Check-in successful',
                'checkin_time' => Carbon::now()->toDateTimeString()
            ], 200);
        }

        // ✅ CHECK-OUT
        if (!$attendance || $attendance->checkout) {
            return response()->json([
                'status' => false,
                'message' => 'Check-in not found or already checked out'
            ], 400);
        }

       $checkoutTime = Carbon::now();

$diffInMinutes = $attendance->checkin->diffInMinutes($checkoutTime);

$hours = intdiv($diffInMinutes, 60);
$minutes = $diffInMinutes % 60;

$formattedTime = '';

if ($hours > 0) {
    $formattedTime .= $hours . ' hour' . ($hours > 1 ? 's' : '');
}

if ($minutes > 0) {
    if ($formattedTime !== '') {
        $formattedTime .= ' ';
    }
    $formattedTime .= $minutes . ' minute' . ($minutes > 1 ? 's' : '');
}

$attendance->update([
    'checkout' => $checkoutTime,
    'totaltime' => $formattedTime
]);


        return response()->json([
            'status' => true,
            'message' => 'Check-out successful',
            'checkout_time' => $checkoutTime->toDateTimeString(),
            'total_time' => $attendance->totaltime
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json([
            'status' => false,
            'message' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        // Optional: log error
        Log::error('CheckinCheckout Error', [
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong. Please try again.'
        ], 500);
    }
}

public function history()
{
    $userId = auth()->id();

    $attendance = CheckinCheckout::where('user_id', $userId)
        ->orderBy('checkin', 'desc')
        ->paginate(15);

    return response()->json([
        'status' => true,
        'data' => $attendance
    ]);
}


}