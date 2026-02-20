<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'from_date',
        'to_date',
        'reason',
        'status',
        'leave_type',
        'half_day_period',
        'work_location',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the display name for leave type
     */
    public function getLeaveTypeDisplayAttribute()
    {
        return match($this->leave_type) {
            'full_day' => 'Full Day Leave',
            'half_day' => 'Half Day Leave',
            'work_from_home' => 'Work From Home',
            default => 'Unknown'
        };
    }

    /**
     * Get the display name for half day period
     */
    public function getHalfDayPeriodDisplayAttribute()
    {
        return match($this->half_day_period) {
            'morning' => 'Morning (9 AM - 1 PM)',
            'afternoon' => 'Afternoon (1 PM - 6 PM)',
            default => null
        };
    }
}
