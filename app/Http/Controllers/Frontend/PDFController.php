<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Date;
use App\Models\Pdf;
use Barryvdh\DomPDF\Facade\Pdf as PDFGenerator;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    public function pdfList(Request $request)
    {
        $perPage = $request->input('perPage', 10);

        $pdfs = Pdf::with('date')
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('frontend.pdf-list', compact('pdfs'));
    }


    public function calendar(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        if ($request->has('monthnav')) {
            if ($request->input('monthnav') === 'prev') {
                $month--;
                if ($month < 1) {
                    $month = 12;
                    $year--;
                }
            } elseif ($request->input('monthnav') === 'next') {
                $month++;
                if ($month > 12) {
                    $month = 1;
                    $year++;
                }
            }
        }

        $daysWithPdf = Date::whereHas('pdfs')
            ->whereYear('date_value', $year)
            ->whereMonth('date_value', $month)
            ->pluck('date_value')
            ->toArray();

        return view('frontend.calendar', compact('month', 'year', 'daysWithPdf'));
    }

    public function pdfsByDay(Request $request)
    {
        $date_val = $request->date;
        $dateRecord = Date::where('date_value', $date_val)->firstOrFail();

        $pdfs = Pdf::where('date_id', $dateRecord->id)
            ->orderBy('created_at')
            ->get();

        $selectedDateFormatted = \Carbon\Carbon::parse($date_val)->format('d F Y');

        return view('frontend.pdfs-by-date', compact('pdfs', 'selectedDateFormatted', 'date_val'));
    }

    public function show($id)
    {
        $pdf = Pdf::with('date')->findOrFail($id);
        return view('frontend.pdf-viewer', compact('pdf'));
    }

    public function downloadSummary(Request $request)
    {
        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $pdfs = Pdf::with('date')
            ->orderByDesc('updated_at')
            ->paginate($perPage, ['*'], 'page', $page);

        $pdfItems = $pdfs->items();

        $pdf = PDFGenerator::loadView('frontend.summary-report', ['pdfs' => $pdfItems]);
        return $pdf->download('pdf-summary.pdf');
    }

    public function redirectToSSO()
{
    if (auth()->check()) {
        return redirect()->route('pdf-list');
    }
    return view('frontend.signin');
}

}
