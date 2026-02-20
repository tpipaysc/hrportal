@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book me-2"></i>Company Policies</h2>
        <a href="{{ route('staff.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.policies.index') }}" class="row g-3">
                <div class="col-md-4">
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
                <div class="col-md-6">
                    <label for="search" class="form-label">Search Policies</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by title or description..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Policies List -->
    @if($policies->count() > 0)
        <div class="row">
            @foreach($policies as $policy)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-header py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <span class="badge bg-light text-dark">
                                {{ \App\Models\HrPolicy::getCategories()[$policy->policy_category] ?? 'Policy' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-dark fw-semibold">{{ $policy->title }}</h5>
                            @if($policy->description)
                                <p class="card-text text-muted small">{{ Str::limit($policy->description, 120) }}</p>
                            @endif
                            <div class="mt-3">
                                @if($policy->effective_date)
                                    <small class="text-muted d-block">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        Effective: {{ \Carbon\Carbon::parse($policy->effective_date)->format('d M, Y') }}
                                    </small>
                                @endif
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    Updated: {{ $policy->updated_at->format('d M, Y') }}
                                </small>
                            </div>
                        </div>
                        <a href="{{ asset('storage/' . $policy->pdf_path) }}" 
   class="btn btn-primary btn-sm w-100" target="_blank">
    <i class="bi bi-download me-1"></i>Download PDF
</a>

                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $policies->appends(request()->query())->links() }}
        </div>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">No Policies Available</h4>
                <p class="text-muted">There are no company policies available at this time.</p>
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('category');
    categorySelect.addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection
