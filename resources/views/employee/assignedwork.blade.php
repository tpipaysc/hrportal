@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Assigned Work (Employee Wise / Project Wise)</h3>

    {{-- FILTERS --}}
    <form method="GET" action="{{ route('assignwork.index') }}" class="mb-3">
        <div class="row">

            {{-- STATUS FILTER --}}
            <div class="col-md-3">
                <label>Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ ($status=='all' || $status=='') ? 'selected' : '' }}>All Status</option>
                    <option value="Pending" {{ $status=='Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Completed" {{ $status=='Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="In Progress" {{ $status=='In Progress' ? 'selected' : '' }}>In Progress</option>
                </select>
            </div>

            {{-- PROJECT FILTER --}}
            <div class="col-md-3">
                <label>Project</label>
                <select name="project" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ ($project=='all' || $project=='') ? 'selected' : '' }}>All Projects</option>

                    @foreach ($projects as $proj)
                        <option value="{{ $proj }}" {{ $project == $proj ? 'selected' : '' }}>
                            {{ $proj }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Employee Name</th>
                <th>Project</th>
                <th>Work Details</th>
                <th>Status</th>
                <th>Work Date</th>
                <th>Assigned At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignWorks as $work)
                <tr>
                    <td>{{ $work->id }}</td>
                    <td>{{ $work->employee->name ?? 'Unknown' }}</td>
                    <td>{{ $work->project_name }}</td>
                    <td>{{ $work->work_details }}</td>

                    <td>
                        @if($work->status == 'Pending')
                            <span class="badge bg-warning text-dark">Pending</span>

                        @elseif($work->status == 'Completed')
                            <span class="badge bg-success">Completed</span>

                        @elseif($work->status == 'In Progress')
                            <span class="badge bg-primary">In Progress</span>

                        @else
                            <span class="badge bg-secondary">{{ $work->status }}</span>
                        @endif
                    </td>

                    <td>{{ \Carbon\Carbon::parse($work->work_date)->format('d M Y') }}</td>
                    <td>{{ $work->created_at->format('d M Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
