<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Support\OperatorStats;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Halaman pantau log kerja operator meja (hanya lihat) lewat link rahasia /pantau-operator/{token}.
 * Tanpa nama pengguna dan IP. Link mati atau salah = 404.
 */
class OperatorLogMonitorController extends Controller
{
    public function __invoke(Request $request, string $token): Response
    {
        $expected = AppSetting::operatorLogToken();
        abort_if($expected === null || ! hash_equals($expected, $token), 404);

        $actor = (string) $request->query('pelaku', '');

        return response()
            ->view('monitor-operators', [
                'lang' => 'id',
                'wide' => true,
                'token' => $token,
                'summary' => OperatorStats::summary(),
                'logs' => OperatorStats::logs($actor),
                'actor' => $actor,
                'actors' => OperatorStats::actors(),
            ])
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
