<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AppSetting;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use App\Support\OperatorStats;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

        $actor = (string) $request->query('pelaku', '');

        return view('admin.operators', [
            'operators' => Operator::query()->orderBy('id')->get(),
            'checkIns' => OperatorStats::checkIns(),
            'logs' => OperatorStats::logs($actor),
            'actor' => $actor,
            'actors' => OperatorStats::actors(),
            'logToken' => AppSetting::operatorLogToken(),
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
            if (Operator::query()->where('username', $username)->orWhere('name', "Meja {$number}")->exists()) {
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
            'name' => ['required', 'string', 'max:60', 'unique:operators,name', Rule::notIn(['Admin', 'Impor offline'])],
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

    /**
     * Ganti nama tampilan akun (mis. "Meja 3" → "Meja VIP 1"); nama pengguna untuk login tidak berubah.
     * Catatan lama (check-in, daftar di tempat, log) ikut memakai nama baru supaya rekap per akun tetap utuh,
     * dan penggantian nama itu sendiri dicatat di log.
     */
    public function rename(Request $request, Operator $operator): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validateWithBag("name{$operator->id}", [
            'display_name' => [
                'required', 'string', 'max:60',
                Rule::unique('operators', 'name')->ignore($operator->id),
                Rule::notIn(['Admin', 'Impor offline']),
            ],
        ], ['display_name.unique' => 'Nama ini sudah dipakai akun lain.', 'display_name.not_in' => 'Nama ini dipakai sistem, pilih nama lain.'], ['display_name' => 'Nama akun']);

        $oldName = $operator->name;
        $newName = trim($validated['display_name']);

        if ($newName === $oldName) {
            return redirect()->route('admin.operators.index');
        }

        DB::transaction(function () use ($operator, $oldName, $newName): void {
            $operator->update(['name' => $newName]);
            Registration::query()->where('checked_in_by', $oldName)->update(['checked_in_by' => $newName]);
            Registration::query()->where('registered_by', $oldName)->update(['registered_by' => $newName]);
            Invitation::query()->where('checked_in_by', $oldName)->update(['checked_in_by' => $newName]);
            ActivityLog::query()->where('actor', $oldName)->update(['actor' => $newName]);
            ActivityLog::record('rename', "Nama akun {$operator->username} diganti dari \"{$oldName}\" menjadi \"{$newName}\"", $operator);
        });

        return redirect()->route('admin.operators.index')
            ->with('success', "Nama akun diganti menjadi {$newName}. Nama pengguna login tetap {$operator->username}.");
    }

    /**
     * Nyalakan/ganti link pantau log operator (hanya lihat). Link baru otomatis mematikan link lama.
     */
    public function storeLogLink(): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $hadLink = AppSetting::operatorLogToken() !== null;
        AppSetting::put(AppSetting::OPERATOR_LOG_TOKEN, Str::random(40));

        return redirect()->route('admin.operators.index')->with('success', $hadLink
            ? 'Link pantau log operator yang baru sudah dibuat. Link lama tidak bisa dibuka lagi.'
            : 'Link pantau log operator sudah aktif. Bagikan hanya ke orang yang berwenang.');
    }

    public function destroyLogLink(): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        AppSetting::put(AppSetting::OPERATOR_LOG_TOKEN, null);

        return redirect()->route('admin.operators.index')->with('success', 'Link pantau log operator dimatikan.');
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
