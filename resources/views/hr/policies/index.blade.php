@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 HR Policy Management</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.policies.upload') }}" class="btn btn-success">
                <i class="bi bi-upload"></i> Upload New Policy
            </a>
            <a href="{{ route('hr.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('hr.policies.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="category" class="form-label">Filter by Category</label>
                    <select name="category" id="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(\App\Models\HrPolicy::getCategories() as $key => $category)
                            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Search Policies</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by title or description..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Policies List -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Policy List ({{ $policies->total() }} policies found)
            </h5>
        </div>
        <div class="card-body">
            @if($policies->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Effective Date</th>
                                <th>Expiry Date</th>
                                <th>Uploaded By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($policies as $policy)
                                <tr>
                                    <td>
                                        <strong>{{ $policy->title }}</strong>
                                        @if($policy->description)
                                            <br><small class="text-muted">{{ Str::limit($policy->description, 100) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ \App\Models\HrPolicy::getCategories()[$policy->policy_category] ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    <td>{!! $policy->status_badge !!}</td>
                                    <td>
                                        @if($policy->effective_date)
                                            {{ \Carbon\Carbon::parse($policy->effective_date)->format('d M, Y') }}
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($policy->expiry_date)
                                            {{ \Carbon\Carbon::parse($policy->expiry_date)->format('d M, Y') }}
                                        @else
                                            <span class="text-muted">No expiry</span>
                                        @endif
                                    </td>
                                    <td>{{ $policy->uploader->name ?? 'Unknown' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($policy->hasPdfFile())
                                                <a href="{{ route('pdf.download', ['type' => 'policy', 'id' => $policy->id]) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="Download PDF">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('hr.policies.edit', $policy->id) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Edit Policy">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="deletePolicy({{ $policy->id }})" title="Delete Policy">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $policies->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-text" style="font-size: 3rem; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No policies found</h5>
                    <p class="text-muted">Upload your first HR policy to get started.</p>
                    <a href="{{ route('hr.policies.upload') }}" class="btn btn-success">
                        <i class="bi bi-upload"></i> Upload Policy
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function deletePolicy(id) {
    if (confirm('Are you sure you want to delete this policy? This action cannot be undone.')) {
        fetch(`/hr/policies/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the policy.');
        });
    }
}

// Auto-submit form when filters change
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('category');
    const statusSelect = document.getElementById('status');
    
    categorySelect.addEventListener('change', function() {
        this.form.submit();
    });
    
    statusSelect.addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection
