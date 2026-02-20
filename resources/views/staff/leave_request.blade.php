@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📝 Submit Leave Request</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('staff.leave.submit') }}">
        @csrf

        <div class="mb-3">
            <label for="leave_type" class="form-label">Leave Type <span class="text-danger">*</span></label>
            <select class="form-select" id="leave_type" name="leave_type" required>
                <option value="">Select Leave Type</option>
                <option value="full_day" {{ old('leave_type') == 'full_day' ? 'selected' : '' }}>Full Day Leave</option>
                <option value="half_day" {{ old('leave_type') == 'half_day' ? 'selected' : '' }}>Half Day Leave</option>
                <option value="work_from_home" {{ old('leave_type') == 'work_from_home' ? 'selected' : '' }}>Work From Home</option>
            </select>
        </div>

        <div class="mb-3" id="half_day_period_section" style="display: none;">
            <label for="half_day_period" class="form-label">Half Day Period <span class="text-danger">*</span></label>
            <select class="form-select" id="half_day_period" name="half_day_period">
                <option value="">Select Period</option>
                <option value="morning" {{ old('half_day_period') == 'morning' ? 'selected' : '' }}>Morning (9 AM - 1 PM)</option>
                <option value="afternoon" {{ old('half_day_period') == 'afternoon' ? 'selected' : '' }}>Afternoon (1 PM - 6 PM)</option>
            </select>
        </div>

        <div class="mb-3" id="work_location_section" style="display: none;">
            <label for="work_location" class="form-label">Work Location <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="work_location" name="work_location" 
                   value="{{ old('work_location') }}" placeholder="e.g., Home Address, Co-working Space">
            <div class="form-text">Please specify where you will be working from</div>
        </div>

        <div class="mb-3">
            <label for="from_date" class="form-label">From Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="from_date" name="from_date" 
                   value="{{ old('from_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="to_date" class="form-label">To Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="to_date" name="to_date" 
                   value="{{ old('to_date') }}" required>
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Reason <span class="text-danger">*</span></label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required>{{ old('reason') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
    </form>

    <!-- Leave Request History -->
    <div class="mt-5">
        <h3 class="mb-4">📋 My Leave Requests</h3>
        
        @if(isset($leaveRequests) && $leaveRequests->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Request Date</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Rejection Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveRequests as $request)
                            @php
                                $statusColors = [
                                    'Pending' => 'warning',
                                    'Approved' => 'success',
                                    'Rejected' => 'danger',
                                ];
                                $statusIcons = [
                                    'Pending' => '⏳',
                                    'Approved' => '✅',
                                    'Rejected' => '❌',
                                ];
                                $leaveTypes = [
                                    'full_day' => 'Full Day Leave',
                                    'half_day' => 'Half Day Leave',
                                    'work_from_home' => 'Work From Home',
                                ];
                                $color = $statusColors[$request->status] ?? 'secondary';
                                $icon = $statusIcons[$request->status] ?? '•';
                            @endphp
                            <tr>
                                <td>{{ $request->created_at->format('d M, Y') }}</td>
                                <td>
                                    {{ $leaveTypes[$request->leave_type] ?? ucfirst($request->leave_type ?? 'Leave') }}
                                    @if($request->leave_type == 'half_day' && $request->half_day_period)
                                        <br><small class="text-muted">({{ ucfirst($request->half_day_period) }})</small>
                                    @endif
                                    @if($request->leave_type == 'work_from_home' && $request->work_location)
                                        <br><small class="text-muted">📍 {{ $request->work_location }}</small>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($request->from_date)->format('d M, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->to_date)->format('d M, Y') }}</td>
                                <td>
                                    <span title="{{ $request->reason }}">
                                        {{ Str::limit($request->reason, 30) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $color }}">
                                        {{ $icon }} {{ $request->status }}
                                    </span>
                                </td>
                                <td>
                                    @if($request->status == 'Rejected' && $request->rejection_reason)
                                        <span class="text-danger" title="{{ $request->rejection_reason }}">
                                            {{ Str::limit($request->rejection_reason, 30) }}
                                        </span>
                                    @elseif($request->status == 'Rejected')
                                        <span class="text-muted">No reason provided</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>You haven't submitted any leave requests yet.
            </div>
        @endif
    </div>
</div>

<script>
document.getElementById('leave_type').addEventListener('change', function() {
    const halfDaySection = document.getElementById('half_day_period_section');
    const workLocationSection = document.getElementById('work_location_section');
    const halfDayPeriodSelect = document.getElementById('half_day_period');
    const workLocationInput = document.getElementById('work_location');
    
    // Hide all conditional sections first
    halfDaySection.style.display = 'none';
    workLocationSection.style.display = 'none';
    
    // Remove required attributes
    halfDayPeriodSelect.required = false;
    workLocationInput.required = false;
    
    if (this.value === 'half_day') {
        halfDaySection.style.display = 'block';
        halfDayPeriodSelect.required = true;
    } else if (this.value === 'work_from_home') {
        workLocationSection.style.display = 'block';
        workLocationInput.required = true;
    }
});

// Trigger change event on page load if old value exists
document.addEventListener('DOMContentLoaded', function() {
    const leaveTypeSelect = document.getElementById('leave_type');
    if (leaveTypeSelect.value) {
        leaveTypeSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
