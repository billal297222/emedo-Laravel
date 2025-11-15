@extends('frontend.layout')

@section('title', $pdf->title)

@section('content')
    <div class="row g-4">
        <aside class="col-lg-4">
            <div class="card shadow-sm mb-3 rounded-4">
                <div class="card-body">
                    <p class="small text-secondary mb-1">
                        <i class="bi bi-calendar-event me-2"></i>
                        {{ \Carbon\Carbon::parse($pdf->created_at)->format('d/m/Y H:i') }}
                    </p>
                    <h5 class="fw-bold mb-2">{{ $pdf->title }}</h5>
                    <p class="text-muted">{{ $pdf->short_desc }}</p>
                </div>
            </div>
            <a href="{{ url()->previous() }}" class="btn btn-link p-0 fs-6">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </aside>
        <main class="col-lg-8">
            <div class="bg-light rounded-4 p-3 text-center" style="height: 700px;">
                <iframe src="{{ asset($pdf->file_path) }}" width="100%" height="100%" style="border:0; border-radius:12px;"></iframe>
            </div>
            <div class="d-flex justify-content-end mt-3 gap-2">
                <a href="{{ asset($pdf->file_path) }}" class="btn btn-outline-primary" target="_blank">
                    View Full Screen <i class="bi bi-box-arrow-up-right ms-1"></i>
                </a>
            </div>
        </main>
    </div>
@endsection
