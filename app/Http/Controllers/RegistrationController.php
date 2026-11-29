<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class RegistrationController extends Controller
{
    /**
     * Halaman utama microsite. Pendaftaran publik ada di PublicRegistrationController (/daftar/...).
     */
    public function index(): View
    {
        return view('landing');
    }
}
