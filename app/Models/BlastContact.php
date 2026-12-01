<?php

namespace App\Models;

use Database\Factories\BlastContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Kontak dari impor Excel untuk blasting awal undangan.
 * Kolom link (vip|tamu) menentukan isi {link}; lang menentukan bahasa halaman tujuan.
 */
class BlastContact extends Model
{
    /** @use HasFactory<BlastContactFactory> */
    use HasFactory;

    public const MAX_ROWS_PER_IMPORT = 2000;

    protected $guarded = ['id'];

    /**
     * Link konfirmasi bersama (/und-vip atau /und-tamu), kosong bila kolom link tidak diisi.
     */
    public function rsvpLink(): string
    {
        if (! array_key_exists((string) $this->link, config('forum.invitation_links'))) {
            return '';
        }

        return route('undangan.show', $this->lang === 'en'
            ? ['link' => $this->link, 'lang' => 'en']
            : ['link' => $this->link]);
    }
}
