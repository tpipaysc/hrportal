@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🎉 Add New Holiday</h2>
        <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Holidays
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Holiday Details</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('hr.holidays.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="holiday_name" class="form-label">Holiday Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="holiday_name" name="holiday_name" 
                                   value="{{ old('holiday_name') }}" required 
                                   placeholder="e.g., Independence Day">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="holiday_date" class="form-label">Holiday Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="holiday_date" name="holiday_date" 
                                   value="{{ old('holiday_date') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="holiday_type" class="form-label">Holiday Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="holiday_type" name="holiday_type" required>
                                <option value="">Select Type</option>
                                <option value="national" {{ old('holiday_type') == 'national' ? 'selected' : '' }}>
                                    National Holiday
                                </option>
                                <option value="religious" {{ old('holiday_type') == 'religious' ? 'selected' : '' }}>
                                    Religious Holiday
                                </option>
                                <option value="company" {{ old('holiday_type') == 'company' ? 'selected' : '' }}>
                                    Company Holiday
                                </option>
                                <option value="optional" {{ old('holiday_type') == 'optional' ? 'selected' : '' }}>
                                    Optional Holiday
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="is_recurring" name="is_recurring" 
                                       value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_recurring">
                                    <strong>Recurring Holiday</strong>
                                </label>
                                <div class="form-text">Check if this holiday repeats every year</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" 
                              placeholder="Optional description or notes about this holiday">{{ old('description') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Holiday
                    </button>
                    <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-fill year if holiday date is changed
document.getElementById('holiday_date').addEventListener('change', function() {
    const selectedDate = new Date(this.value);
    const currentYear = new Date().getFullYear();
    
    if (selectedDate.getFullYear() !== currentYear) {
        console.log('Holiday is in year:', selectedDate.getFullYear());
    }
});

// Form validation feedback
document.querySelector('form').addEventListener('submit', function(e) {
    const holidayName = document.getElementById('holiday_name').value.trim();
    const holidayDate = document.getElementById('holiday_date').value;
    const holidayType = document.getElementById('holiday_type').value;
    
    if (!holidayName || !holidayDate || !holidayType) {
        e.preventDefault();
        alert('Please fill in all required fields.');
    }
});
</script>
@endsection
