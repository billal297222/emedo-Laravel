@extends('frontend.layout')

@section('title', 'PDFs List')

@push('styles')
    <style>
        .pdf-page-wrapper {
            min-width: 1310px;
        }

        @media(max-width: 1200px) {
            .pdf-page-wrapper {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        .pdf-box {
            background: #f5f5f7;
            border-radius: 20px;
            padding: 20px 15px;
            min-height: 60vh;
            width: 100%;
        }

        .pdf-list-scroll {
            max-height: 70vh;
            overflow-y: auto;
            scrollbar-color: #babfc9 #f5f5f7;
            scrollbar-width: thin;
        }

        .pdf-list-scroll::-webkit-scrollbar {
            width: 10px;
            background: #f5f5f7;
        }

        .pdf-list-scroll::-webkit-scrollbar-thumb {
            background: #dee1e7;
            border-radius: 10px;
        }

        .pdf-row {
            padding: 20px 8px 10px 8px;
            border-bottom: 1px solid #e4e6ee;
            background: transparent;
        }

        .pdf-date {
            font-size: 13px;
            color: #999;
            font-weight: 500;
        }

        .pdf-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: #23272e;
            margin-top: 2px;
        }

        .pdf-desc {
            font-size: 15px;
            color: #484d54;
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #2563eb;
            border: none;
            background: none;
            font-weight: 600;
            font-size: 1.03rem;
        }

        .pagination .page-item.active .page-link {
            background: #2563eb;
            color: #fff;
            border-radius: 13px;
            border: none;
        }

        .pagination .page-item.disabled .page-link {
            color: #b5c5de;
            background: none;
        }

        .btn-download, .btn-custom {
            background: #0d6efd;
            border-radius: 15px;
            font-weight: 600;
            color: #fff;
            padding: 10px 25px;
            font-size: 1rem;
            border: none;
            box-shadow: 0 1px 8px #207cf233;
            transition: background 0.17s;
        }

        .btn-download:hover, .btn-custom:hover {
            background: #0554c7;
            color: #fff;
        }
    </style>
@endpush

@section('content')
<div class="pdf-page-wrapper" style="max-width:1325px; margin-left:auto; margin-right:auto;">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 px-2" style="padding-left:7px;">
        <h1 style="font-weight:700; font-size:2rem; color: #0D6EFD;">Changes Summary</h1>
        <a href="{{ route('calendar') }}" class="btn btn-custom">
            Go to Calendar
        </a>
    </div>

    {{-- Main list --}}
    <div class="pdf-box">
        @if ($pdfs->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center" style="height:43vh;">
                <svg width="82" height="56" viewBox="0 0 82 56" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="mb-4" style="opacity:.15;">
                    <rect x="13" y="23" width="56" height="21" rx="5" fill="#000" />
                    <rect x="23" y="36" width="36" height="4" rx="2" fill="#000" />
                </svg>
                <h4 class="fw-semibold text-center mt-0" style="color:#1a232b;">No PDFs found to show.</h4>
                <p class="mt-0 mb-0 text-center" style="color:#6c7077;">When a PDF is added, it will be displayed here.</p>
            </div>
        @else
            <div class="pdf-list-scroll">
                @foreach ($pdfs as $pdf)
                    <div class="pdf-row">
                        <div class="pdf-date">
                            {{ \Carbon\Carbon::parse(optional($pdf->date)->date_value)->format('d/m/Y') ?? 'N/A' }}
                        </div>
                        <div class="pdf-title">{{ $pdf->title }}</div>
                        <div class="pdf-desc">{{ $pdf->short_desc }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pagination & Download --}}
    @php
        $currentPage = $pdfs->currentPage();
        $lastPage = $pdfs->lastPage();
        $perPage = $pdfs->perPage();
        $availablePageSizes = [5, 10, 20, 50];
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4"
        style="max-width:1300px; margin:0 auto; gap:12px;">
        <div class="d-flex align-items-center gap-3 mb-2 mb-md-0">
            <label for="perPage" class="mb-0" style="font-weight:500; color:#555;">Rows per page:</label>
            <form method="get" id="perPageForm" style="display:inline;">
                <select id="perPage" class="form-select form-select-sm" name="perPage"
                    style="width:74px; font-weight:500; border-radius:8px; display:inline-block;"
                    onchange="document.getElementById('perPageForm').submit()">
                    @foreach ($availablePageSizes as $pageSize)
                        <option value="{{ $pageSize }}" {{ $perPage == $pageSize ? ' selected' : '' }}>
                            {{ $pageSize }}
                        </option>
                    @endforeach
                </select>
            </form>
            <span class="text-muted small" style="margin-left:7px;">
                Page <strong>{{ $currentPage }}</strong> of <strong>{{ $lastPage }}</strong>
            </span>
        </div>
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:18px;">
            <nav>
                <ul class="pagination mb-0 justify-content-end" style="--bs-pagination-border-radius:14px;">
                    <li class="page-item{{ $currentPage == 1 ? ' disabled' : '' }}">
                        <form method="get" id="pagePrevForm" style="display:inline;">
                            <input type="hidden" name="perPage" value="{{ $perPage }}">
                            <button class="page-link px-3" type="submit" name="page" value="{{ $currentPage - 1 }}">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                        </form>
                    </li>
                    @for ($page = 1; $page <= $lastPage; $page++)
                        <li class="page-item{{ $currentPage == $page ? ' active' : '' }}">
                            <form method="get" style="display:inline;">
                                <input type="hidden" name="perPage" value="{{ $perPage }}">
                                <button class="page-link px-3" type="submit" name="page" value="{{ $page }}">
                                    {{ $page }}
                                </button>
                            </form>
                        </li>
                    @endfor
                    <li class="page-item{{ $currentPage == $lastPage ? ' disabled' : '' }}">
                        <form method="get" id="pageNextForm" style="display:inline;">
                            <input type="hidden" name="perPage" value="{{ $perPage }}">
                            <button class="page-link px-3" type="submit" name="page" value="{{ $currentPage + 1 }}">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
           <a href="{{ route('download-summary', ['page' => request('page'), 'perPage' => request('perPage')]) }}" class="btn btn-download ms-2">
    Download Summary
</a>

        </div>
    </div>
</div>
@endsection
