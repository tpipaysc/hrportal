@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🎉 Holiday Management</h2>
        <div>
            <a href="{{ route('hr.holidays.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Holiday
            </a>
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#bulkModal">
                <i class="fas fa-upload"></i> Bulk Import
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Year Filter -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <select name="year" class="form-select" onchange="this.form.submit()">
                    @for($i = date('Y') - 2; $i <= date('Y') + 2; $i++)
                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-outline-primary">Filter</button>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Holidays</h5>
                    <h3>{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">National</h5>
                    <h3>{{ $stats['national'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Religious</h5>
                    <h3>{{ $stats['religious'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Company</h5>
                    <h3>{{ $stats['company'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Holidays Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Holidays for {{ $year }}</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Holiday Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Recurring</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $holiday)
                            <tr>
                                <td>{{ $holiday->holiday_date->format('d M, Y') }}</td>
                                <td><strong>{{ $holiday->holiday_name }}</strong></td>
                                <td>
                                    <span class="badge bg-{{ $holiday->holiday_type == 'national' ? 'success' : ($holiday->holiday_type == 'religious' ? 'warning' : ($holiday->holiday_type == 'company' ? 'info' : 'secondary')) }}">
                                        {{ $holiday->holiday_type_display }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($holiday->description, 50) }}</td>
                                <td>
                                    @if($holiday->is_recurring)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.holidays.show', $holiday) }}" 
                                           class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('hr.holidays.edit', $holiday) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('hr.holidays.destroy', $holiday) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No holidays found for {{ $year }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $holidays->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Modal -->
<div class="modal fade" id="bulkModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Import Holidays</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('hr.holidays.bulk-store') }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Instructions:</strong> Add multiple holidays at once. Leave optional fields blank if not needed.
                    </div>
                    
                    <div id="bulkHolidaysContainer">
                        <!-- Holiday rows will be added dynamically -->
                        <div class="bulk-holiday-row mb-3 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="holidays[0][holiday_name]" class="form-control" 
                                           placeholder="Holiday Name" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="date" name="holidays[0][holiday_date]" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="holidays[0][holiday_type]" class="form-select" required>
                                        <option value="">Type</option>
                                        <option value="national">National</option>
                                        <option value="religious">Religious</option>
                                        <option value="company">Company</option>
                                        <option value="optional">Optional</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeBulkRow(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-success" onclick="addBulkRow()">
                        <i class="fas fa-plus"></i> Add Another Holiday
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Import Holidays</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let holidayRowCount = 1;

function addBulkRow() {
    const container = document.getElementById('bulkHolidaysContainer');
    const newRow = document.createElement('div');
    newRow.className = 'bulk-holiday-row mb-3 p-3 border rounded';
    newRow.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="holidays[${holidayRowCount}][holiday_name]" class="form-control" 
                       placeholder="Holiday Name" required>
            </div>
            <div class="col-md-3">
                <input type="date" name="holidays[${holidayRowCount}][holiday_date]" class="form-control" required>
            </div>
            <div class="col-md-3">
                <select name="holidays[${holidayRowCount}][holiday_type]" class="form-select" required>
                    <option value="">Type</option>
                    <option value="national">National</option>
                    <option value="religious">Religious</option>
                    <option value="company">Company</option>
                    <option value="optional">Optional</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeBulkRow(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newRow);
    holidayRowCount++;
}

function removeBulkRow(button) {
    const rows = document.querySelectorAll('.bulk-holiday-row');
    if (rows.length > 1) {
        button.closest('.bulk-holiday-row').remove();
    }
}
</script>
@endsection
