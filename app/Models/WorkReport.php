<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkReport extends Model
{
    protected $fillable = [
        'user_id', 'report_date', 'tasks_done', 'issues', 'next_plan','project_name'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getEmployeeAttribute()
    {
        return $this->user?->employee;
    }
}
