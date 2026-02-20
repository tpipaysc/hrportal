<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'work_date',
        'work_details',
        'project_name',
        'status',
        'notes',
    ];
    
    
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
