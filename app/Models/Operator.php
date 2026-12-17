<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

/**
 * Akun operator hari H: login dengan nama pengguna + sandi, hanya bisa membuka Check-in dan Daftar di Tempat.
 * Setiap check-in / daftar di tempat dicatat atas nama akun ini.
 */
class Operator extends Model
{
    protected $guarded = ['id'];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Sandi acak yang mudah dibacakan/diketik: tanpa huruf/angka yang mirip (0/o, 1/l/i).
     */
    public static function generatePassword(int $length = 10): string
    {
        $alphabet = 'abcdefghjkmnpqrstuvwxyz23456789';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        return $password;
    }

    public static function attempt(string $username, string $password): ?self
    {
        $operator = self::query()->where('username', mb_strtolower(trim($username)))->first();

        return $operator && $operator->is_active && Hash::check($password, $operator->password) ? $operator : null;
    }
}
