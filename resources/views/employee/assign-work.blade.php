@extends('layouts.app')

@section('content')
<h3>Assign Work to: {{ $employee->name }}</h3>

<form action="{{ route('employee.assign.work.store', $employee->id) }}" method="POST">
    @csrf

    <label>Work Date</label>
<input type="datetime-local" name="work_date" class="form-control" required>

    <label class="mt-2">Project Name</label>
    <input type="text" name="project_name" class="form-control" placeholder="Enter project name" required>

    <label class="mt-2">Work Description</label>
    <textarea name="work_details" class="form-control" rows="4" required></textarea>

    <button class="btn btn-success mt-3">Save Assignment</button>
</form>
@endsection
