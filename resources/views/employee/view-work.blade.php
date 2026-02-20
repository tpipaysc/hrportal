@extends('layouts.app')

@section('content')
<h3>Assigned Work for {{ $employee->name }}</h3>

<table class="table table-bordered mt-3">
    <thead class="table-dark">
        <tr>
            <th>Date & Time</th>
            <th>Project Name</th>
            <th>Work Details</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employee->assignedWorks as $work)
        <tr>
            <td>{{ \Carbon\Carbon::parse($work->work_date)->format('Y-m-d H:i:s') }}</td>
            <td>{{ $work->project_name }}</td>
            <td>{{ $work->work_details }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">No work assigned yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('employee.index') }}" class="btn btn-secondary">Back</a>
@endsection
