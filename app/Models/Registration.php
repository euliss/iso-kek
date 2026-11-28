<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'business_matching_need' => 'boolean',
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    public static function generateRegCode(string $type): string
    {
        $prefix = ($type === 'investor') ? 'SEZ-INV' : 'SEZ-GEN';
        $year = date('Y');
        $randomNumber = rand(1000, 9999);
        $code = "{$prefix}-{$year}-{$randomNumber}";

        while (self::where('reg_code', $code)->exists()) {
            $randomNumber = rand(1000, 9999);
            $code = "{$prefix}-{$year}-{$randomNumber}";
        }

        return $code;
    }
}
