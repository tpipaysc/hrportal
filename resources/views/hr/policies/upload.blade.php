@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Upload HR Policies</h2>
        <a href="{{ route('hr.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-upload me-2"></i>
                        Upload Policy PDF
                    </h5>
                </div>
                <div class="card-body">
                    <form id="uploadPolicyForm" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Policy Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="policy_category" class="form-label">Policy Category <span class="text-danger">*</span></label>
                                    <select class="form-select" id="policy_category" name="policy_category" required>
                                        <option value="">Select Category</option>
                                        <option value="general">General Policy</option>
                                        <option value="leave">Leave Policy</option>
                                        <option value="attendance">Attendance Policy</option>
                                        <option value="conduct">Code of Conduct</option>
                                        <option value="safety">Safety Policy</option>
                                        <option value="benefits">Benefits Policy</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active">Active</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pdf_file" class="form-label">Policy PDF File <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="pdf_file" name="pdf_file" accept=".pdf" required>
                                    <div class="form-text">Max file size: 10MB</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="effective_date" class="form-label">Effective Date</label>
                                    <input type="date" class="form-control" id="effective_date" name="effective_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date</label>
                                    <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" 
                                      placeholder="Optional description for this policy"></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-upload"></i> Upload Policy
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Instructions
                    </h5>
                </div>
                <div class="card-body">
                    <h6>How to Upload Policies:</h6>
                    <ol class="small">
                        <li>Enter a descriptive policy title</li>
                        <li>Select the appropriate category</li>
                        <li>Choose status (Active or Draft)</li>
                        <li>Upload the PDF file (max 10MB)</li>
                        <li>Set effective and expiry dates if applicable</li>
                        <li>Click "Upload Policy"</li>
                    </ol>
                    
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> Once uploaded, all staff can download active policies from their dashboard.
                    </div>
                    
                    <h6 class="mt-3">Policy Categories:</h6>
                    <ul class="small">
                        <li><strong>General Policy:</strong> Company-wide policies</li>
                        <li><strong>Leave Policy:</strong> Leave rules and procedures</li>
                        <li><strong>Attendance Policy:</strong> Attendance guidelines</li>
                        <li><strong>Code of Conduct:</strong> Behavioral expectations</li>
                        <li><strong>Safety Policy:</strong> Safety procedures</li>
                        <li><strong>Benefits Policy:</strong> Employee benefits information</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadForm = document.getElementById('uploadPolicyForm');
    
    uploadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('/hr/policies/upload', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                uploadForm.reset();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while uploading the policy.');
        });
    });
});
</script>
@endsection
