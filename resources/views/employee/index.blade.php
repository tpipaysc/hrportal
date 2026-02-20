@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <form method="GET" action="{{ url()->current() }}" class="d-flex gap-2">
        <input type="text" name="id" class="form-control" placeholder="Filter by ID" value="{{ request('id') }}">
        <input type="text" name="name" class="form-control" placeholder="Filter by Name" value="{{ request('name') }}">

        <button type="submit" class="btn btn-primary">Search</button>

        {{-- Reset Filters --}}
        <a href="{{ url()->current() }}" class="btn btn-secondary">
            Reset
        </a>
    </form>

    <a href="{{ route('hr.employee.create') }}" class="btn btn-success">+ Add Employee</a>
</div>


<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Joining Date</th>
            <th>Department</th>
            <th>Branch</th>
            <th>Role</th>
            <th>Assign Work</th>
            <th>View Work</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>
                <a href="{{ route('employee.show', $employee->id) }}" style="text-decoration: none; color: inherit;"
                    onmouseover="this.style.fontWeight='bold'; this.style.textDecoration='underline';"
                    onmouseout="this.style.fontWeight='normal'; this.style.textDecoration='none';">
                    {{ $employee->name }}
                </a>
            </td>

            <td>{{ $employee->designation }}</td>
            <td>{{ $employee->joining_date }}</td>
            <td>{{ $employee->department }}</td>
            <td>{{ $employee->branch ? $employee->branch->name . ' - ' . $employee->branch->city : 'N/A' }}</td>
            <td>{{ $employee->user ? ucfirst(str_replace('_', ' ', $employee->user->role)) : 'N/A' }}</td>
            <td>
                <a href="{{ route('employee.assign.work', $employee->id) }}"
                   class="btn btn-sm btn-primary">
                    Assign Work
                </a>
            </td>
            <td>
                <a href="{{ route('employee.view.work', $employee->id) }}"
                   class="btn btn-sm btn-info">
                    View Work
                </a>
            </td>

<td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('employee.show', $employee->id) }}" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('employee.edit', $employee->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="{{ route('employee.destroy', $employee->id) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

        </tr>
        @empty
        <tr>
            <td colspan="9">No employees found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $employees->withQueryString()->links() }} {{-- Pagination --}}
@endsection