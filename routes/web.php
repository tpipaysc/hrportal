<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\HRProjectManagerController;
use App\Http\Controllers\ProjectManagerTaskController;
use App\Http\Controllers\BranchManagerController;
use App\Http\Controllers\AssistantManagerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\HrDashboardController;
use App\Http\Controllers\StaffActionController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ResignationController;
use App\Http\Controllers\WorkReportController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\PdfUploadController;
use App\Http\Controllers\CheckinCheckoutController;

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Redirect based on role after login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        
        // Dynamic role-based routing
        $roleRoutes = [
            'superadmin' => 'superadmin.dashboard',
            'admin' => 'admin.dashboard',
            'director' => 'director.dashboard',
            'hr' => 'hr.dashboard',
            'branch_manager' => 'branch_manager.dashboard',
            'assistant_manager' => 'assistant_manager.dashboard',
            'staff' => 'staff.dashboard',
            'project_manager' => 'pm.dashboard',
        ];

        // If role is defined in routes, redirect to its dashboard
        if (isset($roleRoutes[$role])) {
            return redirect()->route($roleRoutes[$role]);
        }

        // For new or custom roles, check permissions
        $user = auth()->user();
        
        // If user has admin permissions, show admin dashboard
        if ($user->hasAnyPermission(['create roles', 'create employees', 'view roles'])) {
            return redirect()->route('superadmin.dashboard');
        }

        // If user has HR permissions, show HR dashboard
        if ($user->hasAnyPermission(['approve leave requests', 'mark attendance', 'view payroll'])) {
            return redirect()->route('hr.dashboard');
        }

        // If user has branch manager permissions, show branch manager dashboard
        if ($user->hasAnyPermission(['update work status', 'approve leave requests'])) {
            return redirect()->route('branch_manager.dashboard');
        }

        // Default fallback
        return view('dashboard');
    })->name('dashboard');
    
    // Profile routes for all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/edit-profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/payroll/{payroll}/payslip', [PayrollController::class, 'printPayslip'])->name('payroll.payslip');
});

// Global PDF download route
Route::get('/pdf/download/{type}/{id}', [PdfUploadController::class, 'download'])->name('pdf.download');

// -------------------
// ADMIN/SUPERADMIN SHARED ROUTES - PERMISSION BASED
// -------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/superadmin/dashboard', [SuperAdminController::class, 'index'])->name('superadmin.dashboard');
    Route::get('/admin/dashboard', [SuperAdminController::class, 'index'])->name('admin.dashboard');
    
    // Branch Management
    Route::middleware(['permission:create branches'])->group(function () {
        Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
    });
    Route::middleware(['permission:view branches'])->group(function () {
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::get('/branches/{branch}', [BranchController::class, 'show'])->name('branches.show');
    });
    Route::middleware(['permission:edit branches'])->group(function () {
        Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
    });
    Route::middleware(['permission:delete branches'])->group(function () {
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');
    });
    
    // Role Management
    Route::middleware(['permission:create roles'])->group(function () {
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    });
    Route::middleware(['permission:view roles'])->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    });
    Route::middleware(['permission:edit roles'])->group(function () {
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    });
    Route::middleware(['permission:delete roles'])->group(function () {
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });
    
    // Permission Management
    Route::middleware(['permission:edit roles'])->group(function () {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::put('/permissions/{role}', [PermissionController::class, 'update'])->name('permissions.update');
    });
    
    // HR Assignment
    Route::middleware(['permission:edit roles'])->group(function () {
        Route::get('/assign-hr', [SuperAdminController::class, 'assignHR'])->name('superadmin.assignHR');
        Route::post('/assign-hr', [SuperAdminController::class, 'storeHR']);
    });
    
    // Employee Management (All permissions)
    Route::middleware(['permission:create employees'])->group(function () {
        Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');
        Route::post('/employee', [EmployeeController::class, 'store'])->name('employee.store');
    });
    Route::middleware(['permission:edit employees'])->group(function () {
        Route::get('/employee/{id}/edit', [EmployeeController::class, 'edit'])->name('employee.edit');
        Route::put('/employee/{id}', [EmployeeController::class, 'update'])->name('employee.update');
    });
    Route::middleware(['permission:delete employees'])->group(function () {
        Route::delete('/employee/{id}', [EmployeeController::class, 'destroy'])->name('employee.destroy');
    });
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/employee', [EmployeeController::class, 'index'])->name('employee.index');
        Route::get('/employee/{id}', [EmployeeController::class, 'show'])->name('employee.show');
    });

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/list', [AttendanceController::class, 'list'])->name('attendance.list');
    Route::get('/attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');
    Route::get('/attendance/{date}', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/save', [AttendanceController::class, 'save'])->name('attendance.save');

    // Check-in/Check-out Routes
    Route::middleware(['permission:view checkin checkout'])->group(function () {
        Route::get('/checkin-checkout', [CheckinCheckoutController::class, 'index'])->name('checkin-checkout.index');
        Route::get('/checkin-checkout/user/{user}', [CheckinCheckoutController::class, 'userHistory'])->name('checkin-checkout.user-history');
        Route::get('/checkin-checkout/today', [CheckinCheckoutController::class, 'todaySummary'])->name('checkin-checkout.today');
        Route::get('/checkin-checkout/stats', [CheckinCheckoutController::class, 'stats'])->name('checkin-checkout.stats');
    });
    Route::middleware(['permission:export checkin checkout'])->group(function () {
        Route::get('/checkin-checkout/export', [CheckinCheckoutController::class, 'export'])->name('checkin-checkout.export');
    });

    Route::post('/payroll/generate', [PayrollController::class, 'generatePayroll'])->name('payroll.generate');
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/export', [PayrollController::class, 'export'])->name('payroll.export');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::middleware(['permission:approve leave requests'])->group(function () {
        Route::get('/leave-resignations', [HrDashboardController::class, 'viewRequests'])->name('hr.requests');
        Route::patch('/leave/{id}/status', [HrDashboardController::class, 'updateLeaveStatus']);
        Route::patch('/resignation/{id}/status', [HrDashboardController::class, 'updateResignationStatus']);
    });
    
    Route::middleware(['permission:assign work'])->group(function () {
        Route::get('/employee/{id}/assign-work', [EmployeeController::class, 'assignWork'])->name('employee.assign.work');
        Route::post('/employee/{id}/assign-work', [EmployeeController::class, 'storeAssignedWork'])->name('employee.assign.work.store');
    });
    Route::middleware(['permission:view assigned work'])->group(function () {
        Route::get('/employee/{id}/view-work', [EmployeeController::class, 'viewWork'])->name('employee.view.work');
    });

    Route::middleware(['permission:assign work'])->group(function () {
        Route::get('/project-managers', [HRProjectManagerController::class, 'index'])->name('hr.project_managers');
        Route::get('/project-managers/{id}/assign', [HRProjectManagerController::class, 'assignTeam'])->name('hr.assign_team');
        Route::post('/project-managers/assign', [HRProjectManagerController::class, 'storeAssignment'])->name('hr.store_assignment');
    });
    Route::middleware(['permission:assign work'])->group(function () {
        Route::get('/pm/dashboard', [ProjectManagerTaskController::class, 'dashboard'])->name('pm.dashboard');
        Route::get('/pm/tasks', [ProjectManagerTaskController::class, 'index'])->name('pm.tasks');
        Route::get('/pm/tasks/create', [ProjectManagerTaskController::class, 'create'])->name('pm.tasks.create');
        Route::post('/pm/tasks', [ProjectManagerTaskController::class, 'store'])->name('pm.tasks.store');
    });

    Route::middleware(['permission:view work reports'])->group(function () {
        Route::get('/work-reports', [WorkReportController::class, 'index'])->name('workreport.index');
    });
    Route::middleware(['permission:view assigned work'])->group(function () {
        Route::get('/assignwork/list', [App\Http\Controllers\AssignedWorkController::class, 'index'])->name('assignwork.index');
    });
});


// -------------------
// DIRECTOR ROUTES (access controlled by director permission)
// -------------------
Route::middleware(['auth'])->prefix('director')->group(function () {
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/dashboard', [DirectorController::class, 'index'])->name('director.dashboard');
        Route::get('/employee', [EmployeeController::class, 'index'])->name('director.employee.index');
        Route::get('/employee/{id}', [EmployeeController::class, 'show'])->name('director.employee.show');
    });
    
    Route::middleware(['permission:view attendance'])->group(function () {
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('director.attendance.index');
    });
    Route::middleware(['permission:view payroll'])->group(function () {
        Route::get('/payroll', [PayrollController::class, 'index'])->name('director.payroll.index');
    });
});

// -------------------
// HR ROUTES (access controlled by permissions)
// -------------------
Route::middleware(['auth'])->prefix('hr')->group(function () {
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/dashboard', [HrDashboardController::class, 'index'])->name('hr.dashboard');
    });
    
    // HR Leave Request (HR can also request leave)
    Route::get('/leave/request', [LeaveController::class, 'create'])->name('hr.leave.request.form');
    Route::post('/leave/request', [LeaveController::class, 'store'])->name('hr.leave.request.submit');
    Route::get('/leave-resignations', [HrDashboardController::class, 'viewRequests'])->name('hr.leave.requests');
    Route::patch('/leave/{id}/status', [HrDashboardController::class, 'updateLeaveStatus'])->name('hr.leave.update');
    Route::patch('/resignation/{id}/status', [HrDashboardController::class, 'updateResignationStatus'])->name('hr.resignation.update');
    
    // HR Employee Management (create, edit, view permissions)
    Route::middleware(['permission:create employees'])->group(function () {
        Route::get('/employee/create', [EmployeeController::class, 'create'])->name('hr.employee.create');
        Route::post('/employee', [EmployeeController::class, 'store'])->name('hr.employee.store');
    });
    Route::middleware(['permission:edit employees'])->group(function () {
        Route::get('/employee/{id}/edit', [EmployeeController::class, 'edit'])->name('hr.employee.edit');
        Route::put('/employee/{id}', [EmployeeController::class, 'update'])->name('hr.employee.update');
    });
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/employee', [EmployeeController::class, 'index'])->name('hr.employee.index');
        Route::get('/employee/{id}', [EmployeeController::class, 'show'])->name('hr.employee.show');
    });
    
    Route::middleware(['permission:assign work'])->group(function () {
        Route::get('/employee/{id}/assign-work', [EmployeeController::class, 'assignWork'])->name('hr.employee.assign.work');
        Route::post('/employee/{id}/assign-work', [EmployeeController::class, 'storeAssignedWork'])->name('hr.employee.assign.work.store');
    });
    Route::middleware(['permission:view assigned work'])->group(function () {
        Route::get('/employee/{id}/view-work', [EmployeeController::class, 'viewWork'])->name('hr.employee.view.work');
    });
    
    Route::middleware(['permission:view attendance'])->group(function () {
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('hr.attendance.index');
        Route::get('/attendance/list', [AttendanceController::class, 'list'])->name('hr.attendance.list');
        Route::get('/attendance/{date}', [AttendanceController::class, 'mark'])->name('hr.attendance.mark');
    });
    Route::middleware(['permission:mark attendance'])->group(function () {
        Route::post('/attendance/save', [AttendanceController::class, 'save'])->name('hr.attendance.save');
    });

    // Check-in/Check-out Routes for HR
    Route::middleware(['permission:view checkin checkout'])->group(function () {
        Route::get('/checkin-checkout', [CheckinCheckoutController::class, 'index'])->name('hr.checkin-checkout.index');
        Route::get('/checkin-checkout/user/{user}', [CheckinCheckoutController::class, 'userHistory'])->name('hr.checkin-checkout.user-history');
        Route::get('/checkin-checkout/today', [CheckinCheckoutController::class, 'todaySummary'])->name('hr.checkin-checkout.today');
        Route::get('/checkin-checkout/stats', [CheckinCheckoutController::class, 'stats'])->name('hr.checkin-checkout.stats');
    });
    Route::middleware(['permission:export checkin checkout'])->group(function () {
        Route::get('/checkin-checkout/export', [CheckinCheckoutController::class, 'export'])->name('hr.checkin-checkout.export');
    });

    Route::middleware(['permission:view payroll'])->group(function () {
        Route::get('/payroll', [PayrollController::class, 'index'])->name('hr.payroll.index');
    });
    
    // Holiday Management Routes
    Route::resource('holidays', HolidayController::class)->names([
        'index' => 'hr.holidays.index',
        'create' => 'hr.holidays.create',
        'store' => 'hr.holidays.store',
        'show' => 'hr.holidays.show',
        'edit' => 'hr.holidays.edit',
        'update' => 'hr.holidays.update',
        'destroy' => 'hr.holidays.destroy',
    ]);
    
    Route::post('/holidays/bulk-store', [HolidayController::class, 'bulkStore'])->name('hr.holidays.bulk-store');
    Route::get('/holidays/upcoming/{days?}', [HolidayController::class, 'upcoming'])->name('hr.holidays.upcoming');
    Route::get('/holidays/calendar/{year?}', [HolidayController::class, 'calendar'])->name('hr.holidays.calendar');
    
    // Letter Management Routes - Permissions-based
    Route::middleware(['permission:view branches'])->group(function () {
        Route::get('/letters/upload', [PdfUploadController::class, 'showUploadForm'])->name('hr.letters.upload');
        Route::post('/letters/upload', [PdfUploadController::class, 'store'])->name('hr.letters.upload.store');
    });
    
    // Policy Management Routes - Permissions-based
    Route::middleware(['permission:view branches'])->group(function () {
        Route::get('/policies', [PdfUploadController::class, 'showPolicyList'])->name('hr.policies.index');
        Route::get('/policies/upload', [PdfUploadController::class, 'showPolicyUploadForm'])->name('hr.policies.upload');
        Route::post('/policies/upload', [PdfUploadController::class, 'storePolicy'])->name('hr.policies.upload.store');
        Route::get('/policies/{id}/edit', [PdfUploadController::class, 'editPolicy'])->name('hr.policies.edit');
        Route::put('/policies/{id}', [PdfUploadController::class, 'updatePolicy'])->name('hr.policies.update');
        Route::delete('/policies/{id}', [PdfUploadController::class, 'deletePolicy'])->name('hr.policies.destroy');
    });
});

// -------------------
// BRANCH MANAGER ROUTES (also accessible by admin/superadmin)
// -------------------
Route::middleware(['auth'])->prefix('branch_manager')->group(function () {
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/dashboard', [BranchManagerController::class, 'index'])->name('branch_manager.dashboard');
    });
    Route::middleware(['permission:approve leave requests'])->group(function () {
        Route::get('/requests', [BranchManagerController::class, 'viewRequests'])->name('branch_manager.requests');
        Route::patch('/leave/{id}/status', [BranchManagerController::class, 'updateLeaveStatus'])->name('branch_manager.leave.update');
        Route::patch('/resignation/{id}/status', [BranchManagerController::class, 'updateResignationStatus'])->name('branch_manager.resignation.update');
    });
    
    // Branch Manager Employee Management (view only)
    Route::middleware(['permission:view employees'])->group(function () {
        Route::get('/employee', [EmployeeController::class, 'index'])->name('branch_manager.employee.index');
        Route::get('/employee/{id}', [EmployeeController::class, 'show'])->name('branch_manager.employee.show');
    });

    // Check-in/Check-out Routes for Branch Manager
    Route::middleware(['permission:view checkin checkout'])->group(function () {
        Route::get('/checkin-checkout', [CheckinCheckoutController::class, 'index'])->name('branch_manager.checkin-checkout.index');
        Route::get('/checkin-checkout/user/{user}', [CheckinCheckoutController::class, 'userHistory'])->name('branch_manager.checkin-checkout.user-history');
        Route::get('/checkin-checkout/today', [CheckinCheckoutController::class, 'todaySummary'])->name('branch_manager.checkin-checkout.today');
    });
});

// -------------------
// ASSISTANT MANAGER ROUTES (access controlled by permissions)
// -------------------
Route::middleware(['auth'])->prefix('assistant_manager')->group(function () {
    Route::middleware(['permission:update work status'])->group(function () {
        Route::get('/dashboard', [AssistantManagerController::class, 'index'])->name('assistant_manager.dashboard');
        Route::get('/team-work', [AssistantManagerController::class, 'viewTeamWork'])->name('assistant_manager.team_work');
        Route::patch('/work/{id}/status', [AssistantManagerController::class, 'updateWorkStatus'])->name('assistant_manager.work.update');
    });
});

// -------------------
// PROJECT MANAGER ROUTES (access controlled by permissions)
// -------------------
Route::middleware(['auth', 'permission:assign work'])->prefix('pm')->group(function () {
    Route::get('/dashboard', [ProjectManagerTaskController::class, 'dashboard'])->name('pm.dashboard');
    Route::get('/tasks', [ProjectManagerTaskController::class, 'index'])->name('pm.tasks');
    Route::get('/tasks/create', [ProjectManagerTaskController::class, 'create'])->name('pm.tasks.create');
    Route::post('/tasks', [ProjectManagerTaskController::class, 'store'])->name('pm.tasks.store');
});

// --------------------
// STAFF ROUTES
// --------------------
Route::middleware(['auth', 'role:staff'])->prefix('staff')->group(function () {
    Route::get('/my-documents', [CertificateController::class, 'myCertificates'])
    ->name('certificates.index');

Route::post('/my-documents', [CertificateController::class, 'store'])
    ->name('certificates.store');
    Route::get('/dashboard', [\App\Http\Controllers\StaffDashboardController::class, 'index'])->name('staff.dashboard');
    Route::get('/certificates', [CertificateController::class, 'myCertificates'])->name('staff.certificates');
    Route::get('/certificates/pdf/{id}', [CertificateController::class, 'downloadPdf'])->name('staff.certificates.pdf');
    Route::get('/certificate/{id}/view', [CertificateController::class, 'view'])->name('certificates.view');
    Route::get('/certificate/{id}/download', [CertificateController::class, 'downloadPdf'])->name('certificates.download');

    Route::get('/leave/request', [LeaveController::class, 'create'])->name('staff.leave.request');
    Route::post('/leave/request', [LeaveController::class, 'store'])->name('staff.leave.submit');
    Route::get('/resignation/request', [ResignationController::class, 'create'])->name('staff.resignation.request');
    
    Route::post('/resignation/request', [ResignationController::class, 'store'])->name('staff.resignation.submit');
    Route::get('/my-work-reports', [WorkReportController::class, 'myReports'])->name('workreport.my');
    Route::post('/my-work-reports', [WorkReportController::class, 'store'])->name('workreport.store');
    Route::get('/assigned-work', [\App\Http\Controllers\AssignedWorkController::class, 'myAssignedWork'])->name('staff.assigned.work');
    Route::post('/assigned-work/{id}/update', [\App\Http\Controllers\AssignedWorkController::class, 'update'])->name('staff.assigned.work.update');
    
    // Staff Attendance View
    Route::get('/attendance', [AttendanceController::class, 'myAttendance'])->name('staff.attendance');
    
    // Staff Documents Routes
    Route::get('/documents', [PdfUploadController::class, 'staffDocumentsView'])->name('staff.documents');
    
    // Staff-accessible policies view (read-only)
    Route::get('/policies', [PdfUploadController::class, 'staffPoliciesView'])->name('staff.policies.index');
    
    // Staff-accessible holidays view (read-only)
    Route::get('/holidays', [HolidayController::class, 'staffHolidaysView'])->name('staff.holidays.index');
});

require __DIR__.'/auth.php';
