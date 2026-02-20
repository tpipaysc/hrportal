@extends('layouts.app')

@section('content')
<div class="container">

<h2 class="mb-4">Upload My Documents</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

{{-- ================= STAFF UPLOAD FORM ================= --}}

<form method="POST"
      action="{{ route('certificates.store') }}"
      enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
<label>Document Name</label>
<input type="text"
       name="doc_label"
       class="form-control"
       placeholder="Ex: Marksheet / Experience Letter"
       required>
</div>

<div class="col-md-6 mb-3">
<label>Upload Document</label>
<input type="file"
       name="doc_file"
       class="form-control"
       required>
</div>

</div>

<button class="btn btn-primary">
Upload Document
</button>

</form>

<hr class="my-5">

{{-- ================= STAFF DOCUMENT LIST ================= --}}

<h4>My Uploaded Documents</h4>

<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Document Name</th>
<th>File</th>
<th>Date</th>
</tr>
</thead>

<tbody>

@foreach($certificates as $cert)

<tr>
<td>{{ $cert->id }}</td>
<td>{{ $cert->doc_label }}</td>

<td>
<a href="{{ asset('storage/'.$cert->file_path) }}"
   target="_blank"
   class="btn btn-sm btn-success">
   View
</a>
</td>

<td>{{ $cert->created_at->format('d M Y') }}</td>
</tr>

@endforeach

</tbody>
</table>

</div>
@endsection
