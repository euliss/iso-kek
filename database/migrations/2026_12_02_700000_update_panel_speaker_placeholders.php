<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sesi 1 berganti nama menjadi "Industrial Sector". Kartu pembicara panel: nama diisi "Nama" (sementara) dan
     * KEK pindah ke baris jabatan; moderator menjadi "Nama" tanpa "Nama menyusul".
     * Data yang sudah diedit lewat CMS (foto, nama asli) tidak disentuh: hanya isi awal yang diganti.
     */
    public function up(): void
    {
        foreach (DB::table('landing_texts')->get() as $text) {
            DB::table('landing_texts')->where('id', $text->id)->update([
                'value_id' => $text->value_id === null ? null : str_replace('Industrial Path', 'Industrial Sector', $text->value_id),
                'value_en' => $text->value_en === null ? null : str_replace('Industrial Path', 'Industrial Sector', $text->value_en),
            ]);
        }

        foreach (DB::table('landing_items')->get() as $item) {
            $content = json_decode($item->content, true);
            if (! is_array($content)) {
                continue;
            }

            if ($item->list === 'agenda') {
                $content = json_decode(str_replace('Industrial Path', 'Industrial Sector', $item->content), true);
            }

            if ($item->list === 'speakers') {
                $content = $this->updateSpeaker($content);
            }

            DB::table('landing_items')->where('id', $item->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan.
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private function updateSpeaker(array $content): array
    {
        $name = (string) ($content['name'] ?? '');
        $roleId = (string) ($content['role']['id'] ?? '');

        // Pembicara BUPP isi awal: "KEK X" + "Perwakilan BUPP · Provinsi"
        if (str_starts_with($name, 'KEK ') && str_starts_with($roleId, 'Perwakilan BUPP')) {
            $content['role'] = ['id' => $name, 'en' => substr($name, 4).' SEZ'];
            $content['name'] = 'Nama';
        }

        // Moderator isi awal
        if ($name === 'Perwakilan Setjen Dewan Nasional KEK / Kemenko Perekonomian') {
            $content['name'] = 'Nama';
        }
        if ($roleId === 'Nama menyusul') {
            $content['role'] = ['id' => '', 'en' => ''];
        }

        return $content;
    }
};
