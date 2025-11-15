@extends('frontend.layout')

@section('title', 'All PDFs for ' . ($selectedDateFormatted ?? ''))

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4 px-2">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('calendar') }}"
               class="btn btn-link px-0 py-0 d-flex align-items-center justify-content-center"
               style="background: #eef3fa; width:42px; height:42px; border-radius:50%; box-shadow:0px 2px 9px #cfd8e640;">
                <i class="bi bi-chevron-left fs-3 text-primary"></i>
            </a>
            <div>
                <div class="fw-bold mb-0" style="font-size:1.6rem; color:#182848; letter-spacing:-1px;">All PDFs</div>
                <div class="fs-6 text-muted fw-semibold mt-1 ms-1 d-flex align-items-center gap-1">
                    <i class="bi bi-calendar2-week me-2"></i>{{ $selectedDateFormatted ?? '' }}
                </div>
            </div>
        </div>
        <div>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2">
                <i class="bi bi-file-earmark-text me-2"></i>{{ $pdfs->count() ?? 0 }} PDF{{ $pdfs->count() == 1 ? '' : 's' }}
            </span>
        </div>
    </div>

    @if($pdfs->isEmpty())
        <div class="text-center my-5">
            <h5 class="text-muted">No PDFs found for this date.</h5>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 pb-3" style="max-width: 1100px;">
            @foreach($pdfs as $pdf)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 13px; background: #f4f7fb;">
                        <div class="card-body pb-2">
                            <div class="mb-1" style="font-size:0.93rem; color:#8190a5;">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($pdf->created_at)->format('d/m/Y H:i') }}
                            </div>
                            <div class="fw-semibold" style="font-size:1.09rem; color:#2a2e33;">
                                {{ $pdf->title }}
                            </div>
                        </div>
                        <div class="card-footer border-0 bg-transparent pb-3">
                            <a href="{{ route('view-pdf', $pdf->id) }}" 
                               class="btn btn-outline-primary w-100" 
                               style="font-size:1rem; font-weight:600; border-radius:10px;">
                                <i class="bi bi-file-earmark-richtext me-2"></i>Open pdf
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
