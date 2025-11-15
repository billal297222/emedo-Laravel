<?php

use App\Http\Controllers\Backend\BackendController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\FqaController;
use App\Http\Controllers\Backend\DynamicPagesController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\PdfController;
use App\Http\Controllers\Backend\DashboardController;


Route::middleware(['web', 'auth'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Route::get('/', [BackendController::class, 'index']);
// Route::get('/',[RegisteredUserController::class,'create']);
Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
// Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::get('/fqa', [FqaController::class, 'index'])->name('fqa.index');
Route::get('/dynamic_pages', [DynamicPagesController::class, 'index'])->name('dynamic.index');


// PDF Route
Route::middleware(['auth', 'web'])->controller(PdfController::class)->group(function () {
    Route::get('/pdf', 'index')->name('pdf.index');             // Show PDF list
    Route::post('/pdf/store', 'store')->name('pdf.store');      // Store new PDF
    Route::post('/pdf/update/{id}', 'update')->name('pdf.update'); // Update PDF
    Route::get('/pdf/destroy/{id}', 'destroy')->name('pdf.destroy'); // Delete PDF
    Route::get('/pdf/edit/{id}', 'edit')->name('pdf.edit');     // Edit PDF
    Route::post('pdfs/bulk-delete', 'bulkDelete')->name('pdf.bulk');
    //  Route::delete('/pdfs/bulk-delete', [PdfController::class, 'bulkDelete'])->name('pdf.bulk');

      //yajra
    Route::get('pdf/data', 'getPdf')->name('pdf.data');

});



// Settings Route
Route::prefix('system')->controller(SettingController::class)->group(function () {
    Route::get('/setting', 'index')->name('system.setting');
    Route::post('/update', 'update')->name('system.update');
    Route::get('/setting/admin', 'admin_index')->name('admin.setting');
    Route::post('/update/admin', 'admin_update')->name('admin.update');
    Route::get('/setting/mail', 'mail')->name('mail.setting');
    Route::post('/setting/mail', 'mail_store')->name('mail.update');

    Route::get('active/directory', 'adIndex')->name('directory.setting');
    Route::post('active/directory', 'adUpdate')->name('directory.update');
});






