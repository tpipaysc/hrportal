<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\LoginAPIController;
use App\Http\Controllers\API\AttandanceController;
use App\Http\Controllers\API\LeaveRequestController;

Route::post('login',[LoginAPIController::class,'login']);


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/staff/my-attendance', [AttandanceController::class, 'myAttendance']);
    Route::post('/staff/update-profile', [AttandanceController::class, 'updateProfile']);
    Route::get('/staff/profile', [AttandanceController::class, 'getProfile']);
    Route::post('/logout', [AttandanceController::class, 'logout']);

Route::get('/my-reports', [AttandanceController::class, 'myReports']);
Route::get('/my-assigned-work', [AttandanceController::class, 'myAssignedWork']);
Route::put('/assigned-work/{id}', [AttandanceController::class, 'update']);
Route::post('/work-reports', [AttandanceController::class, 'store']
);




Route::post('/leave-requests', [LeaveRequestController::class, 'store']);
 Route::get('/get-leave-requests', [LeaveRequestController::class, 'index']);
  Route::get('/staff/holidays', [LeaveRequestController::class, 'staffHolidays']);
   Route::get('/birthdays/current-month', [LeaveRequestController::class, 'currentMonthBirthdays']);
   Route::post('/change-password', [AttandanceController::class, 'changePassword']);
    Route::get('/my-documents', [AttandanceController::class, 'myDocuments']);
       Route::get('/policies', [AttandanceController::class, 'hrPolicy']);
        Route::post('/resignation', [AttandanceController::class, 'resignationstore']);
    Route::get('/my-resignation', [AttandanceController::class, 'myResignation']);
    
    
      Route::post('/staff/documents', [AttandanceController::class, 'certificatestore']);
    Route::get('/staff/documents', [AttandanceController::class, 'certificate']);
    Route::post(
    '/staff/documents/{id}',
    [AttandanceController::class, 'destroy']);
    
    
    Route::post('/checkin-checkout',[AttandanceController::class,'checkinCheckout']);
    Route::get('/checkin-checkout/history', [AttandanceController::class, 'history']);
});