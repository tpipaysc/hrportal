@extends('layouts.app')

@section('content')
<h3>My Assigned Work</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Filter and Sort --}}
<form method="GET" class="d-flex gap-2 mb-3">
    <input type="date" name="work_date" class="form-control" value="{{ request('work_date') }}">

    <select name="status" class="form-select">
        <option value="">All Status</option>
        <option value="Pending" {{ request('status')=='Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ request('status')=='In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ request('status')=='Completed' ? 'selected' : '' }}>Completed</option>
    </select>

    <select name="sort" class="form-select">
        <option value="desc" {{ request('sort')=='desc' ? 'selected' : '' }}>Latest First</option>
        <option value="asc" {{ request('sort')=='asc' ? 'selected' : '' }}>Oldest First</option>
    </select>

    <button class="btn btn-primary">Filter</button>
</form>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Date & Time</th>
            <th>Project Name</th>
            <th>Work Details</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Update</th>
        </tr>
    </thead>

    <tbody>
        @forelse($works as $work)
        <tr>
            <td>{{ \Carbon\Carbon::parse($work->work_date)->format('Y-m-d H:i') }}</td>
            <td>{{ $work->project_name ?? '-' }}</td>
            <td>{{ $work->work_details }}</td>
            <td>{{ $work->status }}</td>
            <td>{{ $work->notes ?? '-' }}</td>
            <td>
                <form action="{{ route('staff.assigned.work.update', $work->id) }}" method="POST">
                    @csrf
                    <select name="status" class="form-select mb-1">
                        <option {{ $work->status=='Pending' ? 'selected' : '' }}>Pending</option>
                        <option {{ $work->status=='In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option {{ $work->status=='Completed' ? 'selected' : '' }}>Completed</option>
                    </select>

                    <textarea name="notes" class="form-control mb-1" placeholder="Add notes...">{{ $work->notes }}</textarea>

                    <button class="btn btn-primary btn-sm">Update</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No assigned work found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Pagination --}}
{{ $works->links() }}

@endsection
