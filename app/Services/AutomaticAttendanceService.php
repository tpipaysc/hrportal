<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AutomaticAttendanceService
{
    /**
     * Auto-mark attendance for holidays and Sundays
     */
    public function markAutomaticAttendance($date = null)
    {
        $date = $date ? Carbon::parse($date) : Carbon::now();
        
        // Check if it's a Sunday (0 = Sunday in Carbon)
        $isSunday = $date->dayOfWeek === 0;
        
        // Check if it's a holiday
        $holiday = Holiday::where('date', $date->toDateString())
                         ->where('status', 'active')
                         ->first();
        $isHoliday = $holiday !== null;
        
        // Only mark attendance if it's a Sunday or Holiday
        if (!$isSunday && !$isHoliday) {
            return ['status' => 'skipped', 'reason' => 'Not Sunday or Holiday'];
        }
        
        $status = $isSunday ? 'Sunday' : 'Holiday';
        $reason = $isSunday ? 'Sunday - Weekend' : 'Holiday - ' . $holiday->title;
        
        // Get all active employees
        $employees = Employee::where('status', 'active')->get();
        
        $results = [];
        foreach ($employees as $employee) {
            // Check if attendance already exists for this date
            $existingAttendance = Attendance::where('employee_id', $employee->id)
                                           ->where('date', $date->toDateString())
                                           ->first();
            
            if ($existingAttendance) {
                // Update existing attendance
                $existingAttendance->update([
                    'status' => $status,
                    'reason' => $reason,
                    'is_auto_marked' => true,
                    'check_in' => $status === 'Sunday' ? null : '09:00:00',
                    'check_out' => $status === 'Sunday' ? null : '18:00:00',
                    'work_hours' => $status === 'Sunday' ? 0 : 8,
                ]);
                
                $results[] = [
                    'employee' => $employee->name,
                    'action' => 'updated',
                    'status' => $status
                ];
            } else {
                // Create new attendance record
                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                    'status' => $status,
                    'reason' => $reason,
                    'is_auto_marked' => true,
                    'check_in' => $status === 'Sunday' ? null : '09:00:00',
                    'check_out' => $status === 'Sunday' ? null : '18:00:00',
                    'work_hours' => $status === 'Sunday' ? 0 : 8,
                ]);
                
                $results[] = [
                    'employee' => $employee->name,
                    'action' => 'created',
                    'status' => $status
                ];
            }
        }
        
        $autoMarkType = $isSunday ? 'Sundays' : 'Holidays';
        Log::info("Auto-marked attendance for {$autoMarkType} on {$date->toDateString()}", [
            'results' => $results,
            'date' => $date->toDateString(),
            'type' => $autoMarkType
        ]);
        
        return [
            'status' => 'completed',
            'date' => $date->toDateString(),
            'type' => $autoMarkType,
            'holiday_name' => $isHoliday ? $holiday->title : null,
            'total_employees' => count($employees),
            'results' => $results
        ];
    }
    
    /**
     * Auto-mark attendance for the current month
     */
    public function markCurrentMonthAttendance()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        
        $results = [];
        $current = $startOfMonth->copy();
        
        while ($current->lte($endOfMonth)) {
            // Skip Saturdays (6) as well if needed
            if ($current->dayOfWeek === 0) { // Sunday only
                $result = $this->markAutomaticAttendance($current->toDateString());
                $results[] = $result;
            }
            $current->addDay();
        }
        
        return [
            'status' => 'month_completed',
            'month' => $now->format('F Y'),
            'total_days_processed' => count($results),
            'results' => $results
        ];
    }
    
    /**
     * Get attendance statistics for a given date range
     */
    public function getAttendanceStats($startDate, $endDate)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        // Get all holidays in the range
        $holidays = Holiday::whereBetween('date', [$start, $end])
                          ->where('status', 'active')
                          ->get();
        
        // Get attendance data
        $attendanceData = Attendance::whereBetween('date', [$start, $end])
                                   ->where('is_auto_marked', true)
                                   ->get();
        
        $stats = [
            'total_days' => $start->diffInDays($end) + 1,
            'holidays' => $holidays->count(),
            'auto_marked_records' => $attendanceData->count(),
            'holiday_dates' => $holidays->pluck('date')->toArray(),
            'attendance_by_type' => [
                'Sunday' => $attendanceData->where('status', 'Sunday')->count(),
                'Holiday' => $attendanceData->where('status', 'Holiday')->count(),
            ]
        ];
        
        return $stats;
    }
}
