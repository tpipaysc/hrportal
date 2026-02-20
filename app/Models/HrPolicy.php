<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrPolicy extends Model
{
    protected $fillable = [
        'title',
        'description',
        'policy_category',
        'pdf_path',
        'uploaded_by',
        'status',
        'effective_date',
        'expiry_date',
    ];

    /**
     * Get the user who uploaded the policy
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
            'draft' => 'Draft',
            'expired' => 'Expired',
            default => 'Unknown'
        };
    }

    /**
     * Get the display name for status with color
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'expired' => '<span class="badge bg-danger">Expired</span>',
            default => '<span class="badge bg-light text-dark">Unknown</span>'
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

    /**
     * Check if policy is currently active
     */
    public function isActive()
    {
        return $this->status === 'active' && 
               (!$this->expiry_date || $this->expiry_date >= now());
    }

    /**
     * Scope to get active policies
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where(function ($q) {
                        $q->whereNull('expiry_date')
                          ->orWhere('expiry_date', '>=', now());
                    });
    }

    /**
     * Scope to get policies by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('policy_category', $category);
    }

    /**
     * Get available categories
     */
    public static function getCategories()
    {
        return [
            'general' => 'General Policy',
            'leave' => 'Leave Policy',
            'attendance' => 'Attendance Policy',
            'conduct' => 'Code of Conduct',
            'safety' => 'Safety Policy',
            'benefits' => 'Benefits Policy',
            'other' => 'Other',
        ];
    }
}
