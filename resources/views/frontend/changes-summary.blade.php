@extends('frontend.layout')

@section('title', 'Changes Summary')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold" style="font-size:2.2rem;">Changes Summary</h1>
        <a href="{{ route('calendar') }}" class="btn btn-primary" style="font-weight:600; border-radius:10px;">Go to Calendar</a>
    </div>
    <div style="background: #f5f5f7; border-radius:25px; min-height:60vh; padding:40px 20px 56px 20px;">
        @if($summaries->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center" style="height:43vh;">
                <svg width="82" height="56" viewBox="0 0 82 56" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-4" style="opacity:.15;">
                    <rect x="13" y="23" width="56" height="21" rx="5" fill="#000"/>
                    <rect x="23" y="36" width="36" height="4" rx="2" fill="#000"/>
                </svg>
                <h4 class="fw-semibold text-center mt-0" style="color: #1a232b;">No summaries found to show.</h4>
                <p class="mt-0 mb-0 text-center" style="color: #6c7077;">When a summary is added, it will be displayed here.</p>
            </div>
        @else
            {{-- Usual summary list goes here --}}
        @endif
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <div>
            <button class="btn btn-link p-0 me-3" disabled>
                <span style="font-weight:500;">&#60; Previous</span>
            </button>
            <select class="form-select d-inline w-auto" style="border-radius:7px; font-weight:500; width:70px;">
                <option selected>10</option>
                <option>20</option>
                <option>50</option>
            </select>
            <button class="btn btn-link p-0 ms-3" disabled>
                <span style="font-weight:500;">Next &#62;</span>
            </button>
        </div>
        <a href="{{ route('download-summary') }}" class="btn btn-primary px-4 py-2" style="font-weight:600; border-radius:13px;">
            Download Summary
        </a>
    </div>
@endsection
