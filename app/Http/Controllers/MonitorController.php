<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Support\AttendanceSummary;
use Illuminate\Http\Response;

/**
 * Halaman pantau pendaftar (hanya lihat) lewat link rahasia /pantau/{token} untuk pimpinan dan panitia lain.
 * Pendaftar publik dan tamu undangan yang sudah menjawab digabung dalam satu daftar, terbaru di atas.
 * Link mati atau salah = 404, supaya keberadaan halaman ini tidak terlihat.
 */
class MonitorController extends Controller
{
    public function __invoke(string $token): Response
    {
        $expected = AppSetting::monitorToken();
        abort_if($expected === null || ! hash_equals($expected, $token), 404);

        ['rows' => $rows, 'summary' => $summary, 'trend' => $trend] = AttendanceSummary::build();

        return response()
            ->view('monitor', ['lang' => 'id', 'wide' => true, 'rows' => $rows, 'summary' => $summary, 'trend' => $trend])
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
