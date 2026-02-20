@extends('layouts.app')

@section('content')
<div class="container">

<h3>Certificate Details</h3>

<div class="card p-3 mb-3">
<p><strong>Employee:</strong> {{ $certificate->employee->name }}</p>
<p><strong>Type:</strong> {{ ucfirst($certificate->type) }}</p>
<p><strong>Created:</strong> {{ $certificate->created_at->format('d M Y') }}</p>
</div>

{{-- Success Message --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<hr>

<h5>Attached Document</h5>

@if($certificate->file_path)

<div class="alert alert-info">
    <strong>{{ $certificate->doc_label }}</strong><br>

    <a href="{{ asset('storage/'.$certificate->file_path) }}"
       target="_blank"
       class="btn btn-success mt-2">
       View Document
    </a>
</div>

@else
<p>No document uploaded.</p>
@endif


<button class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#uploadModal">
    Add Document
</button>

</div>

{{-- ================= MODAL ================= --}}

<div class="modal fade" id="uploadModal">
<div class="modal-dialog">
<div class="modal-content">

<form method="POST"
      action="{{ route('certificates.upload', $certificate->id) }}"
      enctype="multipart/form-data">

@csrf

<div class="modal-header">
<h5 class="modal-title">Upload Document</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-3">
<label>Document Name</label>
<input type="text"
       name="doc_label"
       class="form-control"
       placeholder="Ex: Marksheet / Experience Letter"
       required>
</div>

<div class="mb-3">
<label>Select File</label>
<input type="file"
       name="doc_file"
       class="form-control"
       required>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-success">
Upload Document
</button>
</div>

</form>

</div>
</div>
</div>

@endsection
