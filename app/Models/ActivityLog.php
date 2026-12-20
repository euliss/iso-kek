<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Catatan siapa melakukan apa di CMS (login operator, check-in, batal check-in, daftar di tempat).
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    public const ACTIONS = [
        'login' => 'Login',
        'check_in' => 'Check-in',
        'undo_check_in' => 'Batal check-in',
        'onsite' => 'Daftar di tempat',
        'import' => 'Impor offline',
        'set_password' => 'Ganti sandi',
        'export' => 'Unduh daftar peserta',
        'rename' => 'Ganti nama akun',
        'move_vip' => 'Pindah ke VIP',
    ];

    /**
     * Nama pelaku dari sesi: nama akun operator, atau "Admin".
     */
    public static function actor(): string
    {
        return (string) (session('operator_name') ?: 'Admin');
    }

    public static function record(string $action, string $description, ?Model $subject = null): void
    {
        self::query()->create([
            'actor' => self::actor(),
            'action' => $action,
            'description' => mb_substr($description, 0, 500),
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id' => $subject?->getKey(),
            'ip' => request()->ip(),
        ]);
    }

    public function actionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? $this->action;
    }
}
