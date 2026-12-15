<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Admin menyalakan/mengganti atau mematikan link pantau pendaftar (hanya lihat).
 * Membuat link baru otomatis mematikan link lama.
 */
class AdminMonitorLinkController extends Controller
{
    public function store(): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $hadLink = AppSetting::monitorToken() !== null;
        AppSetting::put(AppSetting::MONITOR_TOKEN, Str::random(40));
        Log::info('Monitor link '.($hadLink ? 'replaced' : 'enabled'));

        return redirect()->route('admin.dashboard')->with('success', $hadLink
            ? 'Link pantau baru sudah dibuat. Link lama tidak bisa dibuka lagi.'
            : 'Link pantau sudah aktif. Salin dan bagikan hanya ke orang yang berwenang.');
    }

    public function destroy(): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        AppSetting::put(AppSetting::MONITOR_TOKEN, null);
        Log::info('Monitor link disabled');

        return redirect()->route('admin.dashboard')->with('success', 'Link pantau dimatikan. Link yang sudah dibagikan tidak bisa dibuka lagi.');
    }
}
