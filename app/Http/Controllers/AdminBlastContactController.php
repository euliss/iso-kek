<?php

namespace App\Http\Controllers;

use App\Models\BlastContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Impor kontak dari Excel untuk blasting awal undangan: unduh template, impor, hapus daftar.
 */
class AdminBlastContactController extends Controller
{
    /**
     * Judul kolom template (kolom bertanda * wajib).
     *
     * @var array<int, string>
     */
    public const TEMPLATE_HEADERS = ['Nama *', 'Jabatan', 'Instansi', 'Email *', 'Email Ajudan (CC)', 'Link (vip/tamu)', 'Bahasa (id/en)'];

    private const MAX_ISSUES_SHOWN = 30;

    public function template(): StreamedResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Kontak');
        $sheet->fromArray(self::TEMPLATE_HEADERS, null, 'A1');
        $this->styleHeader($sheet, 'A1:G1');
        $sheet->freezePane('A2');
        foreach (['A' => 32, 'B' => 30, 'C' => 34, 'D' => 32, 'E' => 32, 'F' => 16, 'G' => 15] as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $this->addListValidation($sheet, 'F2:F'.(BlastContact::MAX_ROWS_PER_IMPORT + 1), '"vip,tamu"');
        $this->addListValidation($sheet, 'G2:G'.(BlastContact::MAX_ROWS_PER_IMPORT + 1), '"id,en"');

        $guide = $spreadsheet->createSheet();
        $guide->setTitle('Petunjuk');
        $guide->fromArray([
            ['Petunjuk pengisian'],
            ['Isi data di sheet "Kontak", mulai baris 2. Satu baris = satu penerima. Sheet ini tidak ikut diimpor.'],
            ['Nama dan Email wajib diisi. Satu sel email berisi satu alamat saja.'],
            ['Email Ajudan (CC): opsional, menerima tembusan email.'],
            ['Link: "vip" = penerima diarahkan ke /und-vip (diisi ajudan), "tamu" = ke /und-tamu. Kosong = {link} di email tidak berisi apa-apa.'],
            ['Bahasa: "en" untuk tamu luar negeri (link dibuka dalam Bahasa Inggris). Kosong = id.'],
            ['Email yang sama dalam satu daftar akan memperbarui data lama, tidak membuat penerima ganda.'],
            [''],
            ['Contoh baris (salin ke sheet Kontak bila perlu):'],
            self::TEMPLATE_HEADERS,
            ['Dr. Budi Santoso', 'Direktur Utama', 'PT Contoh Kawasan', 'budi@contoh.co.id', 'sekretaris@contoh.co.id', 'tamu', 'id'],
        ], null, 'A1');
        $guide->getStyle('A1')->getFont()->setBold(true)->setSize(12);
        $this->styleHeader($guide, 'A10:G10');
        foreach (['A' => 32, 'B' => 22, 'C' => 24, 'D' => 26, 'E' => 26, 'F' => 16, 'G' => 15] as $column => $width) {
            $guide->getColumnDimension($column)->setWidth($width);
        }

        $spreadsheet->setActiveSheetIndex(0);

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'Template_Kontak_Blasting_ISBF_2026.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function import(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'list_name' => ['required', 'string', 'max:100'],
            'file' => ['required', 'file', 'extensions:xlsx', 'max:5120'],
        ], [], ['list_name' => 'Nama daftar', 'file' => 'File Excel']);

        $listName = trim($validated['list_name']);

        try {
            $rows = $this->readRows($request->file('file')->getRealPath());
        } catch (\Throwable $e) {
            Log::warning('Blast contact import unreadable: '.$e->getMessage());

            return back()->withErrors(['file' => 'File tidak bisa dibaca. Pastikan formatnya .xlsx (simpan ulang dari Excel), lalu coba lagi.']);
        }

        $columns = $this->detectColumns($rows[0] ?? []);
        if (! isset($columns['full_name'], $columns['email'])) {
            return back()->withErrors(['file' => 'Kolom "Nama" dan "Email" tidak ditemukan di baris pertama. Gunakan template dari tombol "Unduh template".']);
        }

        $contacts = [];
        $issues = [];
        $seen = [];

        foreach (array_slice($rows, 1, null, true) as $index => $row) {
            $line = $index + 1;
            $value = fn (string $field): string => isset($columns[$field]) ? trim((string) ($row[$columns[$field]] ?? '')) : '';

            if (collect($row)->every(fn ($cell): bool => trim((string) $cell) === '')) {
                continue;
            }

            $name = $value('full_name');
            $email = strtolower($value('email'));
            $cc = strtolower($value('cc_email'));
            $rawLink = $value('link');
            $rawLang = $value('lang');
            $link = $this->normalizeLink($rawLink);
            $lang = $this->normalizeLang($rawLang);

            $problem = match (true) {
                $name === '' => 'Nama kosong.',
                $email === '' => 'Email kosong.',
                ! filter_var($email, FILTER_VALIDATE_EMAIL) => "Email \"{$email}\" tidak valid (satu sel satu email).",
                $cc !== '' && ! filter_var($cc, FILTER_VALIDATE_EMAIL) => "Email ajudan \"{$cc}\" tidak valid.",
                $link === false => "Link \"{$rawLink}\" tidak dikenal. Isi vip, tamu, atau kosongkan.",
                $lang === false => "Bahasa \"{$rawLang}\" tidak dikenal. Isi id atau en.",
                isset($seen[$email]) => "Email {$email} sudah ada di baris {$seen[$email]}.",
                default => null,
            };

            if ($problem !== null) {
                $issues[] = "Baris {$line}: {$problem}";

                continue;
            }

            if (count($contacts) >= BlastContact::MAX_ROWS_PER_IMPORT) {
                $issues[] = 'Maksimal '.BlastContact::MAX_ROWS_PER_IMPORT.' kontak sekali impor. Baris '.$line.' dan seterusnya tidak diimpor.';

                break;
            }

            $seen[$email] = $line;
            $contacts[] = [
                'full_name' => mb_substr($name, 0, 150),
                'job_title' => mb_substr($value('job_title'), 0, 150) ?: null,
                'organization' => mb_substr($value('organization'), 0, 200) ?: null,
                'email' => mb_substr($email, 0, 150),
                'cc_email' => $cc !== '' ? mb_substr($cc, 0, 150) : null,
                'link' => $link,
                'lang' => $lang,
            ];
        }

        if ($contacts === []) {
            return back()->withErrors(['file' => 'Tidak ada baris yang bisa diimpor.'])->with('import_issues', array_slice($issues, 0, self::MAX_ISSUES_SHOWN));
        }

        [$created, $updated] = DB::transaction(function () use ($contacts, $listName): array {
            $created = 0;
            foreach ($contacts as $data) {
                $contact = BlastContact::updateOrCreate(['list_name' => $listName, 'email' => $data['email']], $data);
                $created += $contact->wasRecentlyCreated ? 1 : 0;
            }

            return [$created, count($contacts) - $created];
        });

        Log::info("Blast contacts imported into '{$listName}': {$created} new, {$updated} updated, ".count($issues).' skipped.');

        $message = "Daftar \"{$listName}\": {$created} kontak baru, {$updated} diperbarui.";
        if ($issues !== []) {
            $message .= ' '.count($issues).' baris dilewati, lihat rinciannya di bawah.';
        }

        return back()->with('success', $message)->with('import_issues', array_slice($issues, 0, self::MAX_ISSUES_SHOWN));
    }

    public function destroy(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate(['list_name' => ['required', 'string', 'max:100']]);
        $deleted = BlastContact::where('list_name', $validated['list_name'])->delete();

        return back()->with('success', "Daftar \"{$validated['list_name']}\" dihapus ({$deleted} kontak).");
    }

    /**
     * Baris dari sheet "Kontak" (atau sheet pertama), dimulai dari judul kolom.
     *
     * @return array<int, array<int, mixed>>
     */
    private function readRows(string $path): array
    {
        $reader = IOFactory::createReader('Xlsx');
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getSheetByName('Kontak') ?? $spreadsheet->getSheet(0);

        return $sheet->toArray(null, true, false, false);
    }

    /**
     * Cocokkan judul kolom secara longgar (ID/EN), urutan kolom bebas.
     *
     * @param  array<int, mixed>  $header
     * @return array<string, int>
     */
    private function detectColumns(array $header): array
    {
        $columns = [];

        foreach ($header as $index => $title) {
            $title = strtolower(trim((string) $title));
            $field = match (true) {
                $title === '' => null,
                str_contains($title, 'ajudan') || str_contains($title, 'cc') || str_contains($title, 'tembusan') => 'cc_email',
                str_contains($title, 'email') || str_contains($title, 'e-mail') || str_contains($title, 'surel') => 'email',
                str_contains($title, 'jabatan') || str_contains($title, 'position') || str_contains($title, 'title') => 'job_title',
                str_contains($title, 'instansi') || str_contains($title, 'organisasi') || str_contains($title, 'perusahaan') || str_contains($title, 'organization') || str_contains($title, 'company') => 'organization',
                str_contains($title, 'link') || str_contains($title, 'kelompok') => 'link',
                str_contains($title, 'bahasa') || str_contains($title, 'lang') => 'lang',
                str_contains($title, 'nama') || str_contains($title, 'name') => 'full_name',
                default => null,
            };

            if ($field !== null && ! isset($columns[$field])) {
                $columns[$field] = $index;
            }
        }

        return $columns;
    }

    /**
     * Hanya "vip"/"tamu" persis, atau alamat yang berakhiran /und-vip / /und-tamu (boleh dengan ?lang=).
     * Kosong -> null; salah ketik seperti "vvvip" -> false supaya barisnya dilaporkan.
     */
    private function normalizeLink(string $value): string|false|null
    {
        $value = strtolower(trim($value));

        if ($value === '') {
            return null;
        }

        if (preg_match('~^(?:(?:https?://[^/]+)?/?und-)?(vip|tamu)/?(?:\?.*)?$~', $value, $match) === 1) {
            return $match[1];
        }

        return false;
    }

    private function normalizeLang(string $value): string|false
    {
        return match (strtolower($value)) {
            '', 'id', 'ind', 'indonesia', 'bahasa indonesia' => 'id',
            'en', 'eng', 'english', 'inggris', 'bahasa inggris' => 'en',
            default => false,
        };
    }

    private function styleHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF16256F']],
        ]);
    }

    private function addListValidation(Worksheet $sheet, string $range, string $options): void
    {
        $validation = new DataValidation;
        $validation->setType(DataValidation::TYPE_LIST)
            ->setAllowBlank(true)
            ->setShowDropDown(true)
            ->setShowErrorMessage(true)
            ->setErrorTitle('Pilihan tidak dikenal')
            ->setError('Pilih dari daftar atau kosongkan.')
            ->setFormula1($options);

        $sheet->setDataValidation($range, $validation);
    }
}
