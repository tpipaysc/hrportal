@extends('layouts.app')

@section('content')
<div class="container">

<h3>My Certificates</h3>

@foreach($certificates as $cert)

<div class="card mb-3 p-3">

<h5>{{ ucfirst($cert->type) }}</h5>
<p>Date: {{ $cert->created_at->format('d M Y') }}</p>

<a href="{{ route('certificates.view', $cert->id) }}"
   class="btn btn-primary btn-sm">
   View
</a>

@if($cert->file_path)
<a href="{{ asset('storage/'.$cert->file_path) }}"
   target="_blank"
   class="btn btn-success btn-sm">
   Document
</a>
@endif

</div>

@endforeach

</div>
@endsection
