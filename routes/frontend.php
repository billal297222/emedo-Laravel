<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\PDFController;
use App\Http\Controllers\Saml2Controller;

Route::get('/login/sso', [Saml2Controller::class, 'login'])->name('login.sso');
Route::get('/', [PDFController::class, 'redirectToSSO'])->name('signin');
// Route::get('/', [PDFController::class, 'index'])->name('pdf-list');

Route::middleware(['auth:saml'])->group(function () {
Route::get('/pdf-list', [PDFController::class, 'pdfList'])->name('pdf-list');
Route::get('/calendar', [PDFController::class, 'calendar'])->name('calendar');
Route::get('/pdfs/by-day', [PDFController::class, 'pdfsByDay'])->name('pdfs-by-day');
Route::get('/pdf/view/{id}', [PDFController::class, 'show'])->name('view-pdf');
Route::get('/summary/download', [PDFController::class, 'downloadSummary'])->name('download-summary');
Route::get('/changes-summary', [PDFController::class, 'showChangesSummary'])->name('changes-summary');
Route::get('/summary', [PDFController::class, 'showSummaryReport'])->name('summary-report');
Route::post('/saml2/logout', [Saml2Controller::class, 'logout'])->name('saml.logout');

});

// Route::get('/pdf-list', [PDFController::class, 'pdfList'])->name('pdf-list');
// Route::get('/calendar', [PDFController::class, 'calendar'])->name('calendar');
// Route::get('/pdfs/by-day', [PDFController::class, 'pdfsByDay'])->name('pdfs-by-day');
// Route::get('/pdf/view/{id}', [PDFController::class, 'show'])->name('view-pdf');
// Route::get('/summary/download', [PDFController::class, 'downloadSummary'])->name('download-summary');
// Route::get('/changes-summary', [PDFController::class, 'showChangesSummary'])->name('changes-summary');
// Route::get('/summary', [PDFController::class, 'showSummaryReport'])->name('summary-report');
// Route::post('/saml2/logout', [Saml2Controller::class, 'logout'])->name('saml.logout');
