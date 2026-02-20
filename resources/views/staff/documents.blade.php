@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-primary">
                <i class="bi bi-file-earmark-text me-2"></i>My Documents
            </h2>
            <p class="text-muted">View and download your official documents</p>
        </div>
    </div>

    @if($documents->count() > 0)
        <div class="row">
            @foreach($documents as $document)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-pdf fs-4 me-2"></i>
                                <span class="badge bg-light text-dark">{{ $document['type_label'] }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title text-dark fw-semibold">{{ $document['title'] }}</h5>
                            @if($document['description'])
                                <p class="card-text text-muted small">{{ Str::limit($document['description'], 100) }}</p>
                            @endif
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $document['date'] }}
                                </small>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="{{ $document['download_url'] }}" class="btn btn-primary btn-sm w-100" target="_blank">Download 
</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder2-open text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">No Documents Available</h4>
                <p class="text-muted">You don't have any documents uploaded yet.</p>
                <p class="text-muted small">Documents like Offer Letters, Joining Letters, and Appointment Letters will appear here once they are uploaded by HR.</p>
            </div>
        </div>
    @endif
</div>
@endsection
