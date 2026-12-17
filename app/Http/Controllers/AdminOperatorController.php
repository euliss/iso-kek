<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CMS > Akun Operator (khusus admin): akun petugas meja registrasi hari H dan catatan aktivitasnya.
 * Sandi hanya ditampilkan sekali, saat dibuat atau direset.
 */
class AdminOperatorController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $operators = Operator::query()->orderBy('id')->get();
        $checkIns = Registration::query()->whereNotNull('checked_in_by')->selectRaw('checked_in_by, count(*) as total')->groupBy('checked_in_by')->pluck('total', 'checked_in_by')
            ->mergeRecursive(Invitation::query()->whereNotNull('checked_in_by')->selectRaw('checked_in_by, count(*) as total')->groupBy('checked_in_by')->pluck('total', 'checked_in_by'))
            ->map(fn ($total): int => is_array($total) ? array_sum($total) : (int) $total);

        $actor = (string) $request->query('pelaku', '');
        $logs = ActivityLog::query()
            ->when($actor !== '', fn ($query) => $query->where('actor', $actor))
            ->latest('id')
            ->limit(300)
            ->get();

        return view('admin.operators', [
            'operators' => $operators,
            'checkIns' => $checkIns,
            'logs' => $logs,
            'actor' => $actor,
            'actors' => ActivityLog::query()->distinct()->orderBy('actor')->pluck('actor'),
        ]);
    }

    /**
     * Buat sekaligus akun Meja 1 s.d. Meja N (default 10) yang belum ada.
     */
    public function generate(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $count = (int) $request->validate(['count' => ['required', 'integer', 'min:1', 'max:30']])['count'];
        $credentials = [];

        for ($number = 1; count($credentials) < $count && $number <= 100; $number++) {
            $username = "meja{$number}";
            if (Operator::query()->where('username', $username)->exists()) {
                continue;
            }

            $password = Operator::generatePassword();
            Operator::query()->create(['name' => "Meja {$number}", 'username' => $username, 'password' => $password]);
            $credentials[] = ['name' => "Meja {$number}", 'username' => $username, 'password' => $password];
        }

        return redirect()->route('admin.operators.index')
            ->with('success', count($credentials).' akun operator dibuat. Catat atau cetak sandinya sekarang: sandi tidak bisa dilihat lagi.')
            ->with('credentials', $credentials);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'username' => ['required', 'string', 'max:30', 'regex:/^[a-z0-9._-]+$/', 'unique:operators,username'],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
        ], [], ['name' => 'Nama akun', 'username' => 'Nama pengguna', 'password' => 'Sandi']);

        // Sandi boleh ditentukan admin; kosong = dibuatkan acak
        $password = filled($validated['password'] ?? null) ? $validated['password'] : Operator::generatePassword();
        unset($validated['password']);
        Operator::query()->create([...$validated, 'password' => $password]);

        return redirect()->route('admin.operators.index')
            ->with('success', "Akun {$validated['name']} dibuat. Catat sandinya sekarang.")
            ->with('credentials', [['name' => $validated['name'], 'username' => $validated['username'], 'password' => $password]]);
    }

    public function resetPassword(Operator $operator): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $password = Operator::generatePassword();
        $operator->update(['password' => $password]);

        return redirect()->route('admin.operators.index')
            ->with('success', "Sandi {$operator->name} direset. Sandi lama tidak berlaku lagi.")
            ->with('credentials', [['name' => $operator->name, 'username' => $operator->username, 'password' => $password]]);
    }

    /**
     * Admin menentukan sendiri sandi baru untuk satu akun operator.
     */
    public function setPassword(Request $request, Operator $operator): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validateWithBag("password{$operator->id}", [
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ], [], ['password' => 'Sandi baru']);

        $operator->update(['password' => $validated['password']]);
        ActivityLog::record('set_password', "Sandi {$operator->name} diganti oleh admin", $operator);

        return redirect()->route('admin.operators.index')
            ->with('success', "Sandi {$operator->name} sudah diganti. Sandi lama tidak berlaku lagi.");
    }

    public function toggle(Operator $operator): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $operator->update(['is_active' => ! $operator->is_active]);

        return redirect()->route('admin.operators.index')
            ->with('success', $operator->is_active
                ? "{$operator->name} diaktifkan kembali."
                : "{$operator->name} dinonaktifkan dan langsung keluar dari CMS.");
    }
}
