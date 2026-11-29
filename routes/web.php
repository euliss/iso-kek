<?php

use App\Http\Controllers\AdminBlastController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminInvitationController;
use App\Http\Controllers\AdminLandingController;
use App\Http\Controllers\InvitationRsvpController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Microsite
Route::get('/', [RegistrationController::class, 'index'])->name('landing');

// Form publik: Investor, Media, Umum
Route::get('/daftar/terima-kasih', [PublicRegistrationController::class, 'thanks'])->name('daftar.thanks');
Route::get('/daftar/{type}', [PublicRegistrationController::class, 'show'])->whereIn('type', ['investor', 'media', 'umum'])->name('daftar.show');
Route::post('/daftar/{type}', [PublicRegistrationController::class, 'store'])->whereIn('type', ['investor', 'media', 'umum'])->middleware('throttle:20,1')->name('daftar.store');

// Undangan khusus: link RSVP unik per orang (tidak ditautkan dari microsite)
Route::get('/undangan/{invitation}', [InvitationRsvpController::class, 'show'])->name('undangan.show');
Route::post('/undangan/{invitation}', [InvitationRsvpController::class, 'store'])->middleware('throttle:20,1')->name('undangan.store');
Route::get('/undangan/{invitation}/terima-kasih', [InvitationRsvpController::class, 'thanks'])->name('undangan.thanks');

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

    Route::get('/undangan', [AdminInvitationController::class, 'index'])->name('invitations.index');
    Route::post('/undangan', [AdminInvitationController::class, 'store'])->name('invitations.store');
    Route::post('/undangan/import', [AdminInvitationController::class, 'import'])->name('invitations.import');
    Route::get('/undangan/export', [AdminInvitationController::class, 'export'])->name('invitations.export');
    Route::post('/undangan/{invitation:id}/kurasi', [AdminInvitationController::class, 'curate'])->name('invitations.curate');
    Route::delete('/undangan/{invitation:id}', [AdminInvitationController::class, 'destroy'])->name('invitations.destroy');

    Route::get('/blasting', [AdminBlastController::class, 'index'])->name('blasts.index');
    Route::post('/blasting/pratinjau', [AdminBlastController::class, 'preview'])->middleware('throttle:60,1')->name('blasts.preview');
    Route::post('/blasting', [AdminBlastController::class, 'send'])->middleware('throttle:10,1')->name('blasts.send');
    Route::get('/blasting/{campaign}', [AdminBlastController::class, 'show'])->name('blasts.show');
    Route::post('/blasting/{campaign}/kirim-ulang', [AdminBlastController::class, 'retryFailed'])->name('blasts.retry');

    // Tampilan depan (teks per section + daftar narasumber, agenda, tanya jawab)
    $landingGroups = array_keys(config('landing.groups'));
    $landingLists = array_keys(config('landing.lists'));
    Route::get('/tampilan', [AdminLandingController::class, 'edit'])->name('landing.edit');
    Route::put('/tampilan/teks/{group}', [AdminLandingController::class, 'updateTexts'])->whereIn('group', $landingGroups)->name('landing.texts.update');
    Route::post('/tampilan/teks/{group}/reset', [AdminLandingController::class, 'resetTexts'])->whereIn('group', $landingGroups)->name('landing.texts.reset');
    Route::put('/tampilan/item/{item}', [AdminLandingController::class, 'updateItem'])->name('landing.items.update');
    Route::post('/tampilan/item/{item}/pindah', [AdminLandingController::class, 'moveItem'])->name('landing.items.move');
    Route::delete('/tampilan/item/{item}', [AdminLandingController::class, 'destroyItem'])->name('landing.items.destroy');
    Route::post('/tampilan/daftar/{list}', [AdminLandingController::class, 'storeItem'])->whereIn('list', $landingLists)->name('landing.items.store');
    Route::post('/tampilan/daftar/{list}/reset', [AdminLandingController::class, 'resetList'])->whereIn('list', $landingLists)->name('landing.items.reset');
});
