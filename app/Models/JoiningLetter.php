<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JoiningLetter extends Model
{
    protected $fillable = [
        'employee_id',
        'employee_name',
        'title',
        'description',
        'pdf_path',
        'uploaded_by',
        'status',
    ];

    /**
     * Get the employee this joining letter belongs to
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who uploaded the joining letter
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the display name for status
     */
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'active' => 'Active',
            'archived' => 'Archived',
            default => 'Unknown'
        };
    }

    /**
     * Check if PDF file exists
     */
    public function hasPdfFile()
    {
        return $this->pdf_path && file_exists(storage_path('app/' . $this->pdf_path));
    }

    /**
     * Get the full PDF file path
     */
    public function getPdfFilePath()
    {
        return $this->pdf_path ? storage_path('app/' . $this->pdf_path) : null;
    }
}
