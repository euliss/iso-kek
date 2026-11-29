<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\RegistrationController;

// Microsite
Route::get('/', [RegistrationController::class, 'index'])->name('landing');

// Form publik: Investor, Media, Umum
Route::get('/daftar/terima-kasih', [PublicRegistrationController::class, 'thanks'])->name('daftar.thanks');
Route::get('/daftar/{type}', [PublicRegistrationController::class, 'show'])->whereIn('type', ['investor', 'media', 'umum'])->name('daftar.show');
Route::post('/daftar/{type}', [PublicRegistrationController::class, 'store'])->whereIn('type', ['investor', 'media', 'umum'])->middleware('throttle:20,1')->name('daftar.store');

// CMS Admin Routes (alamat bisa diganti lewat ADMIN_PATH di .env, tidak ditautkan dari halaman publik)
Route::prefix(config('app.admin_path'))->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/registrations/{id}/status', [AdminController::class, 'updateStatus'])->name('registrations.status');
    Route::post('/registrations/{id}/check-in', [AdminController::class, 'toggleCheckIn'])->name('registrations.checkin');
    Route::delete('/registrations/{id}', [AdminController::class, 'destroy'])->name('registrations.destroy');
    Route::get('/export-excel', [AdminController::class, 'exportExcel'])->name('export.excel');
    Route::post('/blast', [AdminController::class, 'blast'])->middleware('throttle:10,1')->name('blast');
});
