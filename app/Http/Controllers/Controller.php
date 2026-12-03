<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

abstract class Controller
{
    /**
     * Halaman "pendaftaran online ditutup" bila panitia menutupnya (manual atau jam tutup otomatis), selain itu null.
     * Dipakai form publik, form undangan, dan link pendamping, baik saat membuka maupun saat mengirim.
     */
    protected function registrationClosedResponse(Request $request): ?Response
    {
        if (AppSetting::registrationIsOpen()) {
            return null;
        }

        $lang = in_array($request->query('lang', $request->input('lang')), ['id', 'en'], true) ? $request->query('lang', $request->input('lang')) : 'id';
        app()->setLocale($lang);

        return response()->view('daftar.closed', ['lang' => $lang], 403);
    }
}
