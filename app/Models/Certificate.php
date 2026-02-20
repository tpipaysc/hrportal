<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
    'employee_id',
    'type',
    'content',
    'generated_by',
    'file_path',
    'doc_label'
];
    public function employee() {
        return $this->belongsTo(Employee::class);
    }
    
    
}
