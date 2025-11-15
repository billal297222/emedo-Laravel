@extends('frontend.layout')

@section('title', 'Select Date - Calendar')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2 mb-sm-0">
            <i class="bi bi-calendar-week fs-2 text-primary"></i>
            <h1 class="fw-bold mb-0" style="font-size:1.7rem; color:#232d40;">Select a marked Date to see pdf</h1>
        </div>
    </div>

    {{-- Custom Month-Year Selector Bar --}}
    <div class="d-flex align-items-center justify-content-between rounded-4 px-4 py-3 mb-4 calendar-selector-bar"
        style="background:#e9f3ff;">
        <form method="get" action="" class="m-0 p-0 w-100">
            <div class="d-flex align-items-center w-100">
                {{-- Left arrow --}}
                <button name="monthnav" value="prev" type="submit" class="monthnav-btn me-1" title="Previous Month">
                    <i class="bi bi-chevron-left" style="font-size:1.3rem;color:#9ba9c5;"></i>
                </button>
                {{-- Center month/year text with dropdown toggler --}}
                <div class="flex-grow-1 text position-relative" style="min-width:180px;">
                    <span id="calendarSelectorLabel"
                        style="font-weight:600; font-size:1.18rem; color:#232d40; cursor:pointer; min-width:120px; display:inline-block;">
                        {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}
                        <i class="bi bi-caret-down ms-1" style="font-size:.95rem;"></i>
                    </span>
                    <div id="calendarSelectorDropdown" class="d-none position-absolute start-0"
                        style="z-index:20; top:38px; background:#f8fbff; border-radius:9px; box-shadow:0 4px 18px #b6cfff22; padding:12px 20px; min-width:160px;">
                        <select name="month" class="form-select d-inline w-auto me-2" onchange="this.form.submit()"
                            style="min-width:88px;">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? ' selected' : '' }}>
                                    {{ \Carbon\Carbon::createFromDate($year, $m, 1)->format('F') }}
                                </option>
                            @endfor
                        </select>
                        <select name="year" class="form-select d-inline w-auto" onchange="this.form.submit()"
                            style="min-width:89px;">
                            @for ($y = $year - 5; $y <= $year + 1; $y++)
                                <option value="{{ $y }}" {{ $year == $y ? ' selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                {{-- Right arrow --}}
                <button name="monthnav" value="next" type="submit" class="monthnav-btn ms-1" title="Next Month">
                    <i class="bi bi-chevron-right" style="font-size:1.3rem;color:#9ba9c5;"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="calendar-modern rounded-4 shadow-sm p-4 mb-4" style="background: #fff;">
        <table class="table table-borderless text-center align-middle mb-0 " style="table-layout: fixed; min-height:40vh">
            <thead>
                <tr style="font-weight:600; color:#3d4a58;">
                    <th>S</th>
                    <th>M</th>
                    <th>T</th>
                    <th>W</th>
                    <th>T</th>
                    <th>F</th>
                    <th>S</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $date = \Carbon\Carbon::createFromDate($year, $month, 1);
                    $startDay = $date->startOfMonth()->dayOfWeek;
                    $daysInMonth = $date->daysInMonth;
                    $weeks = ceil(($startDay + $daysInMonth) / 7);
                    $dayCounter = 1;
                @endphp

                @for ($week = 0; $week < $weeks; $week++)
                    <tr>
                        @for ($dayOfWeek = 0; $dayOfWeek < 7; $dayOfWeek++)
                            @if ($week === 0 && $dayOfWeek < $startDay)
                                <td><span style="color:#ced2d7;">.</span></td>
                            @elseif ($dayCounter > $daysInMonth)
                                <td><span style="color:#ced2d7;">.</span></td>
                            @else
                                @php
                                    $fullDate = $date->format('Y-m-') . str_pad($dayCounter, 2, '0', STR_PAD_LEFT);
                                    $hasPdf = in_array($fullDate, $daysWithPdf);
                                @endphp
                                <td>
                                    @if ($hasPdf)
                                        <a href="{{ route('pdfs-by-day', ['date' => $fullDate]) }}" class="d-inline-block cal-marked"
                                            title="PDF(s) exist for this date">
                                            {{ $dayCounter }}
                                        </a>
                                    @else
                                        <span style="color:#747c8a; font-weight:500;">{{ $dayCounter }}</span>
                                    @endif
                                </td>
                                @php $dayCounter++; @endphp
                            @endif
                        @endfor
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
    <a href="{{ route('pdf-list') }}" class="btn btn-secondary mt-4" style="font-weight:600; border-radius:10px;">Back to
        PDFs</a>
@endsection

@push('styles')
    <style>
        .calendar-selector-bar {
            user-select: none;
        }

        .monthnav-btn {
            border: none;
            background: none;
            padding: 2px 14px;
            border-radius: 10px;
            transition: background .12s;
            outline: none;
            box-shadow: none;
        }

        .monthnav-btn:hover {
            background: #d6e5ff;
        }

        #calendarSelectorLabel:hover {
            text-decoration: underline;
        }

        .calendar-modern table td {
            height: 50px;
            padding: 0;
            font-size: 1.09rem;
        }

        .calendar-modern .cal-marked {
            border: 1.7px solid #71a8ff;
            color: #232c3b;
            font-weight: 600;
            border-radius: 8px;
            /* Less rounding for box appearance */
            width: 40px;
            /* Rectangular, slightly wider */
            height: 36px;
            /* Rectangular, less high or adjust as needed */
            line-height: 36px;
            /* Matches height for vertical centering */
            background: #f7fbff;
            transition: background 0.17s, box-shadow 0.14s;
            box-shadow: 0 2px 8px rgba(120, 160, 255, 0.04);
            text-align: center;
            display: inline-block;
            position: relative;
            cursor: pointer;
            text-decoration: none;
            font-size: 1.07rem;
            vertical-align: middle;
            margin: 2px 0;
            /* Optional for bolder look: */
            /* box-shadow: 0 1px 6px #3083f32a; */
        }

        .calendar-modern .cal-marked:hover {
            background: #e6f0ff;
            border-color: #2563eb;
            color: #0849b2;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const label = document.getElementById('calendarSelectorLabel');
            const dropdown = document.getElementById('calendarSelectorDropdown');
            label.onclick = function () {
                dropdown.classList.toggle('d-none');
            };
            document.addEventListener('click', function (e) {
                if (!label.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('d-none');
                }
            });
        });
    </script>
@endpush