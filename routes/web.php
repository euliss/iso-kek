<?php

use App\Http\Controllers\AdminBlastContactController;
use App\Http\Controllers\AdminBlastController;
use App\Http\Controllers\AdminCheckInController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminInvitationController;
use App\Http\Controllers\AdminLandingController;
use App\Http\Controllers\AdminLiveUpdateController;
use App\Http\Controllers\AdminMonitorLinkController;
use App\Http\Controllers\AdminOnsiteRegistrationController;
use App\Http\Controllers\AdminOperatorController;
use App\Http\Controllers\AdminOverviewController;
use App\Http\Controllers\InvitationRsvpController;
use App\Http\Controllers\MonitorController;
use App\Http\Controllers\OperatorLogMonitorController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Microsite
Route::get('/', [RegistrationController::class, 'index'])->name('landing');
Route::get('/live', [RegistrationController::class, 'live'])->name('live');
Route::get('/pantau/{token}', MonitorController::class)->middleware('throttle:60,1')->name('monitor');
Route::get('/pantau-operator/{token}', OperatorLogMonitorController::class)->middleware('throttle:60,1')->name('monitor.operators');

// Form publik: Investor, Media, Umum
Route::get('/daftar/terima-kasih', [PublicRegistrationController::class, 'thanks'])->name('daftar.thanks');
Route::get('/daftar/{type}', [PublicRegistrationController::class, 'show'])->whereIn('type', ['investor', 'media', 'umum'])->name('daftar.show');
Route::post('/daftar/{type}', [PublicRegistrationController::class, 'store'])->whereIn('type', ['investor', 'media', 'umum'])->middleware('throttle:20,1')->name('daftar.store');

// Tamu undangan: link bersama /und-vip (VVIP & VIP, diisi ajudan) dan /und-tamu (tamu lain).
// Tidak ditautkan dari microsite; setiap isian menunggu verifikasi panitia.
$invitationLinks = array_keys(config('forum.invitation_links'));
Route::get('/und-{link}', [InvitationRsvpController::class, 'show'])->whereIn('link', $invitationLinks)->name('undangan.show');
Route::post('/und-{link}', [InvitationRsvpController::class, 'store'])->whereIn('link', $invitationLinks)->middleware('throttle:20,1')->name('undangan.store');
Route::get('/und-{link}/terima-kasih', [InvitationRsvpController::class, 'thanks'])->whereIn('link', $invitationLinks)->name('undangan.thanks');

// CMS Admin Routes (alamat bisa diganti lewat ADMIN_PATH di .env, tidak ditautkan dari halaman publik)
Route::prefix(config('app.admin_path'))->name('admin.')->middleware('operator.restrict')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/ringkasan', AdminOverviewController::class)->name('overview');
    Route::get('/pembaruan', AdminLiveUpdateController::class)->middleware('throttle:120,1')->name('live');
    Route::post('/registrations/keputusan', [AdminController::class, 'decide'])->name('registrations.decide');
    Route::post('/registrations/{id}/check-in', [AdminController::class, 'toggleCheckIn'])->name('registrations.checkin');
    Route::post('/registrations/{registration}/pindah-vip', [AdminController::class, 'moveToVip'])->name('registrations.move_vip');
    Route::delete('/registrations/{id}', [AdminController::class, 'destroy'])->name('registrations.destroy');
    Route::get('/export-excel', [AdminController::class, 'exportExcel'])->name('export.excel');
    Route::post('/link-pantau', [AdminMonitorLinkController::class, 'store'])->name('monitor.link.store');
    Route::delete('/link-pantau', [AdminMonitorLinkController::class, 'destroy'])->name('monitor.link.destroy');

    Route::get('/undangan', [AdminInvitationController::class, 'index'])->name('invitations.index');
    Route::get('/undangan/export', [AdminInvitationController::class, 'export'])->name('invitations.export');
    Route::post('/undangan/{invitation}/keputusan', [AdminInvitationController::class, 'decide'])->name('invitations.decide');
    Route::delete('/undangan/{invitation}', [AdminInvitationController::class, 'destroy'])->name('invitations.destroy');

    Route::get('/check-in', [AdminCheckInController::class, 'index'])->name('checkin.index');
    Route::get('/check-in/export', [AdminCheckInController::class, 'export'])->name('checkin.export');
    Route::get('/check-in/sudah-hadir', [AdminCheckInController::class, 'attended'])->name('checkin.attended');
    Route::get('/daftar-di-tempat', [AdminOnsiteRegistrationController::class, 'create'])->name('onsite.create');
    Route::post('/daftar-di-tempat', [AdminOnsiteRegistrationController::class, 'store'])->name('onsite.store');
    Route::post('/daftar-di-tempat/pendaftaran-online', [AdminOnsiteRegistrationController::class, 'updateRegistrationWindow'])->name('onsite.window');
    Route::get('/check-in/offline', [AdminCheckInController::class, 'offline'])->name('checkin.offline');
    Route::post('/check-in/impor', [AdminCheckInController::class, 'import'])->middleware('throttle:10,1')->name('checkin.import');
    Route::post('/check-in/{kind}/{id}', [AdminCheckInController::class, 'checkIn'])->whereIn('kind', AdminCheckInController::KINDS)->whereNumber('id')->name('checkin.store');
    Route::post('/check-in/{kind}/{id}/batal', [AdminCheckInController::class, 'undo'])->whereIn('kind', AdminCheckInController::KINDS)->whereNumber('id')->name('checkin.undo');

    Route::get('/operator', [AdminOperatorController::class, 'index'])->name('operators.index');
    Route::post('/operator/buat-sekaligus', [AdminOperatorController::class, 'generate'])->name('operators.generate');
    Route::post('/operator', [AdminOperatorController::class, 'store'])->name('operators.store');
    Route::post('/operator/{operator}/reset-sandi', [AdminOperatorController::class, 'resetPassword'])->name('operators.reset');
    Route::post('/operator/{operator}/sandi', [AdminOperatorController::class, 'setPassword'])->name('operators.password');
    Route::post('/operator/{operator}/status', [AdminOperatorController::class, 'toggle'])->name('operators.toggle');
    Route::post('/operator/{operator}/nama', [AdminOperatorController::class, 'rename'])->name('operators.rename');
    Route::post('/operator/link-pantau-log', [AdminOperatorController::class, 'storeLogLink'])->name('operators.loglink.store');
    Route::delete('/operator/link-pantau-log', [AdminOperatorController::class, 'destroyLogLink'])->name('operators.loglink.destroy');

    Route::get('/blasting', [AdminBlastController::class, 'index'])->name('blasts.index');
    Route::post('/blasting/pratinjau', [AdminBlastController::class, 'preview'])->middleware('throttle:60,1')->name('blasts.preview');
    Route::get('/blasting/kontak/template', [AdminBlastContactController::class, 'template'])->name('blasts.contacts.template');
    Route::post('/blasting/kontak', [AdminBlastContactController::class, 'import'])->middleware('throttle:10,1')->name('blasts.contacts.import');
    Route::post('/blasting/kontak/hapus', [AdminBlastContactController::class, 'destroy'])->name('blasts.contacts.destroy');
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
    Route::post('/tampilan/gambar/{image}', [AdminLandingController::class, 'updateImage'])->whereIn('image', array_keys(config('landing.images')))->name('landing.images.update');
    Route::delete('/tampilan/gambar/{image}', [AdminLandingController::class, 'destroyImage'])->whereIn('image', array_keys(config('landing.images')))->name('landing.images.destroy');
});
