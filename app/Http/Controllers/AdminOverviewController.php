<?php

namespace App\Http\Controllers;

use App\Support\AttendanceSummary;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CMS > Dashboard: ringkasan kehadiran (angka sama persis dengan halaman pantau).
 * Kartu menuju halaman CMS yang sesuai; halaman Peserta tetap seperti semula.
 */
class AdminOverviewController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        ['summary' => $summary, 'trend' => $trend] = AttendanceSummary::build();

        return view('admin.overview', [
            'summary' => $summary,
            'trend' => $trend,
            'cardLinks' => [
                'kategori:undangan' => route('admin.invitations.index'),
                'kategori:umum' => route('admin.dashboard', ['type' => 'umum']),
                'kategori:investor' => route('admin.dashboard', ['type' => 'investor']),
                'kategori:media' => route('admin.dashboard', ['type' => 'media']),
                'status:menunggu' => route('admin.dashboard', ['status' => 'under_review']),
                'status:aktif' => route('admin.dashboard', ['status' => 'approved']),
                'checkin:sudah' => route('admin.checkin.attended'),
            ],
            'live' => AdminLiveUpdateController::overviewFingerprint(),
        ]);
    }
}
