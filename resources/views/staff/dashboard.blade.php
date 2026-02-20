@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">👋 Welcome, {{ auth()->user()->name }}!</h2>
        </div>
    </div>

    <!-- Documents Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        My Documents
                    </h5>
                </div>
                <div class="card-body">
                    <div id="documents-section">
                        <div class="text-center" id="documents-loading">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading your documents...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">📋 My Certificates</h5>
                    <p class="card-text">View and download your certificates</p>
                    <a href="{{ route('staff.certificates') }}" class="btn btn-light btn-sm">View All</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">📅 Leave Request</h5>
                    <p class="card-text">Submit leave requests and check status</p>
                    <a href="{{ route('staff.leave.request') }}" class="btn btn-light btn-sm">Request Leave</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">📊 Assigned Work</h5>
                    <p class="card-text">Check your assigned tasks and projects</p>
                    <a href="{{ route('staff.assigned.work') }}" class="btn btn-light btn-sm">View Work</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Calendar -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">📅 Attendance Overview</h5>
                </div>
                <div class="card-body">
                    <div class="calendar-grid">
                        <div class="row">
                            <div class="col-12">
                                <h6>Last 30 Days Attendance</h6>
                                <div id="attendance-calendar" class="attendance-calendar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Notifications -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">🔔 Notifications</h5>
                </div>
                <div class="card-body">
                    @foreach($notifications ?? [] as $notification)
                        <div class="alert alert-info alert-sm">
                            {!! $notification !!}
                        </div>
                    @endforeach
                    
                    @if(empty($notifications))
                        <p class="text-muted">No new notifications</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load staff documents
    loadStaffDocuments();
    
    // Render attendance calendar if data is available
    @if(isset($calendarData))
        renderAttendanceCalendar(@json($calendarData));
    @endif
});

function loadStaffDocuments() {
    fetch('{{ route("staff.documents") }}')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('documents-section');
            const loading = document.getElementById('documents-loading');
            
            if (loading) loading.style.display = 'none';
            
            if (data.success && data.documents.length > 0) {
                let html = '<div class="row">';
                data.documents.forEach(doc => {
                    html += `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h6 class="card-title text-primary">${doc.title}</h6>
                                    <p class="card-text small">${doc.description}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">${doc.date}</small>
                                        <a href="${doc.download_url}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                container.innerHTML = html;
            } else {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="bi bi-file-earmark-text text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">No documents available for download</p>
                        <p class="small text-muted">Certificates and letters will appear here when generated by HR</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading documents:', error);
            document.getElementById('documents-section').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Error loading documents. Please try again.
                </div>
            `;
        });
}

function renderAttendanceCalendar(calendarData) {
    const container = document.getElementById('attendance-calendar');
    if (!container) return;
    
    let html = '<div class="row g-1">';
    
    for (let i = 29; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        const dateStr = date.toISOString().split('T')[0];
        const dayOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'][date.getDay()];
        const day = date.getDate();
        
        const attendance = calendarData[dateStr];
        let statusClass = 'btn-outline-secondary';
        let statusText = 'No Record';
        
        if (attendance) {
            switch(attendance.status) {
                case 'Present':
                    statusClass = 'btn-success';
                    statusText = 'P';
                    break;
                case 'Absent':
                    statusClass = 'btn-danger';
                    statusText = 'A';
                    break;
                case 'Leave':
                    statusClass = 'btn-warning';
                    statusText = 'L';
                    break;
                case 'Half Day':
                    statusClass = 'btn-info';
                    statusText = 'HD';
                    break;
            }
        }
        
        html += `
            <div class="col-auto">
                <div class="text-center">
                    <small class="text-muted d-block">${dayOfWeek}</small>
                    <button class="btn btn-sm ${statusClass} rounded-circle" 
                            style="width: 35px; height: 35px;" 
                            title="${day} ${date.toLocaleDateString()}: ${statusText}">
                        ${day}
                    </button>
                </div>
            </div>
        `;
    }
    
    html += '</div>';
    container.innerHTML = html;
}
</script>

<style>
.attendance-calendar {
    max-height: 200px;
    overflow-y: auto;
}

.calendar-grid {
    margin-bottom: 20px;
}

.alert-sm {
    padding: 0.5rem 0.75rem;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.card.border-primary {
    border-color: #0d6efd !important;
}

.card.border-primary .card-title {
    color: #0d6efd !important;
}
</style>
@endsection
