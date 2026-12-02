<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

/**
 * Penanda ringan untuk pembaruan otomatis halaman admin.
 * Halaman Pendaftar Publik dan Tamu Undangan menanyakan endpoint ini berkala;
 * bila penanda berubah (ada data masuk, diubah, atau dihapus), daftar di halaman dimuat ulang tanpa refresh.
 */
class AdminLiveUpdateController extends Controller
{
    public function __invoke(): JsonResponse
    {
        if (! session('admin_authenticated')) {
            return response()->json(['message' => 'Sesi admin habis. Silakan login ulang.'], 401);
        }

        return response()->json([
            'registrations' => $this->fingerprint(Registration::query()),
            'invitations' => $this->fingerprint(Invitation::query()),
        ]);
    }

    /**
     * Jumlah baris + waktu ubah terakhir: berubah saat ada data baru, data diubah, atau data dihapus.
     *
     * @return array{count: int, version: string}
     */
    public static function fingerprint(Builder $query): array
    {
        $row = $query->toBase()->selectRaw('COUNT(*) AS total, MAX(updated_at) AS latest, MAX(id) AS last_id')->first();
        $count = (int) ($row->total ?? 0);

        return [
            'count' => $count,
            'version' => $count.'|'.($row->last_id ?? 0).'|'.($row->latest ?? ''),
        ];
    }
}
