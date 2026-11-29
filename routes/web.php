<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AdminController;

// Public Landing Page & Registration API
Route::get('/', [RegistrationController::class, 'index'])->name('landing');
Route::post('/api/register', [RegistrationController::class, 'store'])->middleware('throttle:20,1')->name('api.register');
Route::post('/api/check-email', [RegistrationController::class, 'checkEmail'])->middleware('throttle:30,1')->name('api.check_email');

// CMS Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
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
