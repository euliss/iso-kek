<?php

namespace App\Http\Middleware;

use App\Models\Operator;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun operator hari H hanya boleh membuka meja Check-in dan Daftar di Tempat.
 * Halaman CMS lain diarahkan kembali ke Check-in. Akun yang dinonaktifkan admin langsung keluar.
 */
class RestrictOperator
{
    /** @var list<string> */
    public const ALLOWED_ROUTES = [
        'admin.login',
        'admin.login.submit',
        'admin.logout',
        'admin.live',
        'admin.checkin.index',
        'admin.checkin.attended',
        'admin.checkin.export',
        'admin.checkin.offline',
        'admin.checkin.store',
        'admin.checkin.undo',
        'admin.onsite.create',
        'admin.onsite.store',
    ];

    public static function isOperator(): bool
    {
        return session('admin_role') === 'operator';
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! self::isOperator()) {
            return $next($request);
        }

        $operator = Operator::query()->find(session('operator_id'));
        if (! $operator || ! $operator->is_active) {
            session()->forget(['admin_authenticated', 'admin_role', 'operator_id', 'operator_name']);

            return redirect()->route('admin.login')->with('error', 'Akun operator sudah dinonaktifkan. Hubungi admin.');
        }

        // Nama akun bisa diganti admin saat operator sedang login: pakai nama terbaru untuk catatan berikutnya.
        if (session('operator_name') !== $operator->name) {
            session(['operator_name' => $operator->name]);
        }

        if ($request->routeIs(...self::ALLOWED_ROUTES)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, 'Akun operator tidak punya akses ke halaman ini.');
        }

        return redirect()->route('admin.checkin.index')
            ->with('warning', 'Akun operator hanya bisa membuka Check-in dan Daftar di Tempat.');
    }
}
