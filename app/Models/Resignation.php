<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resignation extends Model
{
    protected $fillable = [
        'employee_id',
        'employee_name',
        'department',
        'designation',
        'email',
        'resignation_date',
        'last_working_date',
        'notice_period',
        'manager_name',
        'reason',
        'handover_details',
        'attachment',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
