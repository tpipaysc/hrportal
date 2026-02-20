@extends('layouts.app')

@section('content')
<h2>Submit Today’s Work Report</h2>

<form method="POST" action="{{ route('workreport.store') }}">
    @csrf

    <div class="mb-3">
        <label>Tasks Done *</label>
        <textarea name="tasks_done" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Issues (Optional)</label>
        <textarea name="issues" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Next Plan</label>
        <textarea name="next_plan" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Submit Report</button>
</form>
@endsection
