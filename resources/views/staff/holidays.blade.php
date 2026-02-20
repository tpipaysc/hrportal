@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar3 me-2"></i>Holiday Calendar</h2>
        <a href="{{ route('staff.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Year Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.holidays.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="year" class="form-label">Select Year</label>
                    <select name="year" id="year" class="form-select">
                        @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ (request('year', date('Y')) == $y) ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Holiday Type</label>
                    <select name="type" id="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="national" {{ request('type') == 'national' ? 'selected' : '' }}>National Holiday</option>
                        <option value="religious" {{ request('type') == 'religious' ? 'selected' : '' }}>Religious Holiday</option>
                        <option value="company" {{ request('type') == 'company' ? 'selected' : '' }}>Company Holiday</option>
                        <option value="optional" {{ request('type') == 'optional' ? 'selected' : '' }}>Optional Holiday</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Upcoming Holidays -->
    @php
        $upcomingHolidays = $holidays->filter(function($holiday) {
            return \Carbon\Carbon::parse($holiday->holiday_date)->isFuture() || \Carbon\Carbon::parse($holiday->holiday_date)->isToday();
        })->take(5);
    @endphp

    @if($upcomingHolidays->count() > 0)
        <div class="card mb-4 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-clock me-2"></i>Upcoming Holidays</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($upcomingHolidays as $holiday)
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-center p-3 bg-light rounded">
                                <div class="text-center me-3" style="min-width: 60px;">
                                    <div class="fw-bold text-primary" style="font-size: 1.5rem;">
                                        {{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d') }}
                                    </div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('M') }}</small>
                                </div>
                                <div>
                                    <strong>{{ $holiday->holiday_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('l') }}</small>
                                    @if($holiday->holiday_type)
                                        <span class="badge bg-info ms-1">{{ ucfirst($holiday->holiday_type) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- All Holidays List -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-calendar-week me-2"></i>
                All Holidays - {{ request('year', date('Y')) }}
            </h5>
        </div>
        <div class="card-body">
            @if($holidays->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Holiday Name</th>
                                <th>Type</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holidays as $holiday)
                                @php
                                    $isPast = \Carbon\Carbon::parse($holiday->holiday_date)->isPast();
                                    $isToday = \Carbon\Carbon::parse($holiday->holiday_date)->isToday();
                                @endphp
                                <tr class="{{ $isToday ? 'table-success' : ($isPast ? 'text-muted' : '') }}">
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('d M, Y') }}</strong>
                                        @if($isToday)
                                            <span class="badge bg-success ms-1">Today</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($holiday->holiday_date)->format('l') }}</td>
                                    <td>
                                        <i class="bi bi-calendar-heart text-danger me-1"></i>
                                        {{ $holiday->holiday_name }}
                                    </td>
                                    <td>
                                        @php
                                            $typeColors = [
                                                'national' => 'danger',
                                                'religious' => 'warning',
                                                'company' => 'info',
                                                'optional' => 'secondary'
                                            ];
                                            $color = $typeColors[$holiday->holiday_type] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">{{ ucfirst($holiday->holiday_type ?? 'General') }}</span>
                                    </td>
                                    <td>{{ $holiday->description ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if(method_exists($holidays, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $holidays->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3 text-muted">No Holidays Found</h4>
                    <p class="text-muted">No holidays have been scheduled for the selected period.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('year').addEventListener('change', function() {
        this.form.submit();
    });
    document.getElementById('type').addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection
