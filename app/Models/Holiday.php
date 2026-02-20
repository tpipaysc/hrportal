<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'holiday_name',
        'holiday_date',
        'holiday_type',
        'description',
        'is_recurring',
        'created_by',
    ];

    protected $casts = [
        'holiday_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    /**
     * Get the user who created the holiday
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the display name for holiday type
     */
    public function getHolidayTypeDisplayAttribute()
    {
        return match($this->holiday_type) {
            'national' => 'National Holiday',
            'religious' => 'Religious Holiday',
            'company' => 'Company Holiday',
            'optional' => 'Optional Holiday',
            default => 'Unknown'
        };
    }

    /**
     * Scope to get holidays for a specific year
     */
    public function scopeForYear($query, $year)
    {
        return $query->whereYear('holiday_date', $year);
    }

    /**
     * Scope to get recurring holidays
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Scope to get upcoming holidays
     */
    public function scopeUpcoming($query, $days = 30)
    {
        return $query->where('holiday_date', '>=', now())
                    ->where('holiday_date', '<=', now()->addDays($days));
    }
}
