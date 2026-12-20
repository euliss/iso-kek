<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationApproved;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Operator;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route(session('admin_role') === 'operator' ? 'admin.checkin.index' : 'admin.overview');
        }

        return view('admin.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $password = (string) $request->input('password');
        $username = trim((string) $request->input('username'));

        // Nama pengguna diisi = akun operator hari H (hanya Check-in & Daftar di Tempat)
        if ($username !== '') {
            $operator = Operator::attempt($username, $password);
            if (! $operator) {
                return back()->withInput($request->only('username'))->with('error', 'Nama pengguna atau kata sandi operator salah, atau akun nonaktif.');
            }

            $request->session()->regenerate();
            session([
                'admin_authenticated' => true,
                'admin_role' => 'operator',
                'operator_id' => $operator->id,
                'operator_name' => $operator->name,
            ]);
            $operator->forceFill(['last_login_at' => now()])->save();
            ActivityLog::record('login', "{$operator->name} login");

            return redirect()->route('admin.checkin.index')->with('success', "Masuk sebagai {$operator->name}. Semua check-in dan daftar di tempat tercatat atas nama akun ini.");
        }

        $adminPassword = (string) config('app.admin_password');

        // Password diambil dari config (ADMIN_PASSWORD di .env), tanpa default
        if ($adminPassword !== '' && hash_equals($adminPassword, $password)) {
            $request->session()->regenerate();
            session(['admin_authenticated' => true, 'admin_role' => 'admin']);
            session()->forget(['operator_id', 'operator_name']);

            // Halaman pertama setelah login: Dashboard ringkasan kehadiran
            return redirect()->route('admin.overview')->with('success', 'Selamat datang di CMS Indonesia SEZ Outlook 2027');
        }

        return back()->with('error', 'Kata sandi salah. Silakan coba lagi.');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->forget(['admin_authenticated', 'admin_role', 'operator_id', 'operator_name']);

        return redirect()->route('admin.login')->with('info', 'Anda telah keluar dari CMS.');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard(Request $request)
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $query = Registration::query();

        // Filter search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%")
                    ->orWhere('reg_code', 'like', "%{$search}%");
            });
        }

        // Filter type
        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('type', $type);
            }
        }

        // Filter status
        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $registrations = $query->with('companionOf')->latest()->paginate(20)->withQueryString();

        // Metrics
        $metrics = [
            'total' => Registration::count(),
            'umum' => Registration::where('type', 'umum')->count(),
            'investor' => Registration::where('type', 'investor')->count(),
            'media' => Registration::where('type', 'media')->count(),
            'under_review' => Registration::where('status', 'under_review')->count(),
            'approved' => Registration::where('status', 'approved')->count(),
            'approved_online' => Registration::where('status', 'approved')->where('attendance_type', 'daring')->count(),
            'checked_in' => Registration::where('is_checked_in', true)->count(),
            'onsite' => Registration::where('source', Registration::SOURCE_ONSITE)->count(),
        ];

        // Status antrean email blasting
        $mailQueue = [
            'pending' => DB::table('jobs')->count(),
            'failed' => DB::table('failed_jobs')->count(),
        ];

        $live = AdminLiveUpdateController::fingerprint(Registration::query());

        return view('admin.dashboard', compact('registrations', 'metrics', 'mailQueue', 'live'));
    }

    /**
     * Setujui satu/banyak pendaftar sekaligus, sesuai pilihan hadirnya (decision=approve),
     * atau setujui dengan mengalihkan kehadirannya ke daring (decision=online).
     * Email hanya dikirim bila status atau cara hadir benar-benar berubah, jadi klik ulang tidak mengirim email dobel.
     */
    public function decide(Request $request): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => ['integer'],
            'decision' => ['required', Rule::in(['approve', 'online'])],
        ], [], ['ids' => 'Pendaftar', 'decision' => 'Keputusan']);

        $toOnline = $validated['decision'] === 'online';
        $changed = Registration::query()
            ->whereIn('id', $validated['ids'])
            ->get()
            ->filter(fn (Registration $registration): bool => $registration->status !== 'approved'
                || ($toOnline && $registration->attendance_type !== 'daring'));

        foreach ($changed as $registration) {
            $registration->update([
                'status' => 'approved',
                'attendance_type' => $toOnline ? 'daring' : ($registration->attendance_type ?: 'luring'),
                'decided_at' => now(),
            ]);
            Mail::to($registration->email)->queue(new RegistrationApproved($registration));
        }

        Log::info('Registrations approved'.($toOnline ? ' (online)' : '').': '.$changed->pluck('reg_code')->implode(', '));

        $verb = $toOnline ? 'disetujui dan dialihkan ke daring' : 'disetujui';
        $unchanged = count(array_unique($validated['ids'])) - $changed->count();
        $message = "{$changed->count()} pendaftar {$verb}; email pemberitahuan masuk antrean.";
        if ($unchanged > 0) {
            $message .= " {$unchanged} pendaftar dilewati karena sudah {$verb}.";
        }

        return back()->with('success', $message);
    }

    /**
     * Toggle Check In
     */
    public function toggleCheckIn($id)
    {
        if (! session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $registration = Registration::findOrFail($id);
        $registration->is_checked_in = ! $registration->is_checked_in;
        $registration->checked_in_at = $registration->is_checked_in ? now() : null;
        $registration->checked_in_by = $registration->is_checked_in ? ActivityLog::actor() : null;
        $registration->save();
        ActivityLog::record(
            $registration->is_checked_in ? 'check_in' : 'undo_check_in',
            ($registration->is_checked_in ? 'Check-in ' : 'Batal check-in ').$registration->full_name." ({$registration->reg_code}) dari halaman Peserta",
            $registration,
        );

        return response()->json([
            'success' => true,
            'is_checked_in' => $registration->is_checked_in,
            'message' => $registration->is_checked_in
                ? "{$registration->full_name} berhasil check-in on-site."
                : "Check-in {$registration->full_name} dibatalkan.",
        ]);
    }

    /**
     * Pindahkan peserta kategori Umum dari tabel registrations ke tabel invitations dengan tingkat kursi terkunci VIP.
     * Tidak mengirim email otomatis; kode lama dan riwayat check-in tetap dipertahankan.
     */
    public function moveToVip(Request $request, Registration $registration): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        if ($registration->type !== 'umum') {
            return back()->withErrors(['move_vip' => 'Hanya peserta kategori Umum yang dapat dipindahkan ke VIP.']);
        }

        if ($registration->companion_of_invitation_id !== null) {
            return back()->withErrors(['move_vip' => "Peserta {$registration->full_name} tercatat sebagai pendamping VIP sehingga tidak dapat dipindahkan."]);
        }

        $categories = config('forum.invitation_categories');
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys($categories))],
        ], [], ['category' => 'Kategori undangan']);

        $email = strtolower(trim((string) $registration->email));
        if ($email !== '' && Invitation::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return back()->withErrors(['move_vip' => "Email {$registration->email} sudah terdaftar di daftar Tamu Undangan."]);
        }

        $oldCode = $registration->reg_code;
        $notes = array_filter([
            "Dipindahkan dari peserta Umum ({$oldCode}) oleh ".ActivityLog::actor().' pada '.now()->format('d/m/Y H:i').'.',
            $registration->isOnsite() ? 'Sumber awal: daftar di tempat.' : null,
            $registration->admin_notes ? 'Catatan sebelumnya: '.$registration->admin_notes : null,
        ]);

        $invitation = DB::transaction(function () use ($registration, $validated, $notes, $oldCode): Invitation {
            $locked = Registration::query()->whereKey($registration->getKey())->lockForUpdate()->firstOrFail();

            if ($locked->type !== 'umum' || $locked->companion_of_invitation_id !== null) {
                abort(422, 'Data peserta berubah dan tidak dapat dipindahkan ke VIP.');
            }

            $invitation = Invitation::create([
                // Kode SEZ lama tetap bisa dicari di layar check-in dan file offline.
                'legacy_code' => $oldCode,
                'category' => $validated['category'],
                'tier' => 'vip',
                'entry_link' => 'vip',
                'full_name' => $locked->full_name,
                'job_title' => $locked->job_title,
                'organization' => $locked->organization,
                'email' => $locked->email,
                'phone' => $locked->phone,
                'email_lang' => $locked->emailLang(),
                'institution_type' => $locked->category_type,
                'rsvp_status' => 'hadir',
                'attendance_mode' => $locked->attendance_type === 'daring' ? 'daring' : 'luring',
                'approval_status' => $locked->status === 'approved' ? 'disetujui' : 'menunggu',
                'decided_at' => $locked->decided_at,
                'checked_in_at' => $locked->checked_in_at,
                'checked_in_by' => $locked->checked_in_by,
                'consented_at' => $locked->consented_at,
                'agrees_future_contact' => (bool) $locked->agrees_future_contact,
                'responded_at' => $locked->created_at ?? now(),
                'committee_notes' => implode("\n", $notes),
            ]);

            $locked->delete();

            ActivityLog::record(
                'move_vip',
                "Pindah {$invitation->full_name} ({$oldCode}) dari Umum ke VIP ({$invitation->categoryLabel()})",
                $invitation,
            );

            return $invitation;
        });

        Log::info("Registration {$oldCode} moved to VIP invitation {$invitation->id} ({$invitation->category}/vip).");

        return back()
            ->with('success', "{$invitation->full_name} ({$oldCode}) berhasil dipindahkan ke Tamu Undangan VIP ({$invitation->categoryLabel()}). Tidak ada email yang dikirim.")
            ->with('move_vip_success', [
                'name' => $invitation->full_name,
                'old_code' => $oldCode,
                'category' => $invitation->categoryLabel(),
                'url' => route('admin.invitations.index', ['search' => $invitation->full_name])."#tamu-{$invitation->id}",
            ]);
    }

    /**
     * Delete Registration
     */
    public function destroy($id)
    {
        if (! session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $registration = Registration::findOrFail($id);
        $code = $registration->reg_code;
        $registration->delete();

        return response()->json([
            'success' => true,
            'message' => "Data pendaftaran {$code} berhasil dihapus.",
        ]);
    }

    /**
     * Export to Excel (.xlsx) using PhpSpreadsheet
     */
    public function exportExcel(Request $request)
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $query = Registration::query();

        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('type', $type);
            }
        }

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $items = $query->with('companionOf')->latest()->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peserta ISO 2027');

        // Header Styling
        $headers = [
            'A1' => 'No',
            'B1' => 'Kode Registrasi',
            'C1' => 'Kategori',
            'D1' => 'Nama Lengkap',
            'E1' => 'Jabatan',
            'F1' => 'Instansi / Perusahaan',
            'G1' => 'Email',
            'H1' => 'No Kontak / WhatsApp',
            'I1' => 'Kategori / Sektor Usaha',
            'J1' => 'Tipe Kehadiran',
            'K1' => 'Status Verifikasi',
            'L1' => 'Check-in Onsite',
            'M1' => 'Waktu Pendaftaran',
            'N1' => 'Negara / Asal',
            'O1' => 'Bahasa Email',
            'P1' => 'Nama Media',
            'Q1' => 'Jenis Media',
            'R1' => 'Desk Liputan',
            'S1' => 'Website Perusahaan',
            'T1' => 'LinkedIn',
            'U1' => 'Beroperasi di Indonesia',
            'V1' => 'KEK Diminati',
            'W1' => 'Sumber Info',
            'X1' => 'Bersedia Dihubungi',
            'Y1' => 'Pendamping dari (VIP)',
            'Z1' => 'Sumber Pendaftaran',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        // Style the header row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF0B1E4F'], // Navy SEZ
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCBD5E1'],
                ],
            ],
        ];

        $sheet->getStyle('A1:Z1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Fill data
        $row = 2;
        foreach ($items as $index => $item) {
            $detailKategori = match ($item->type) {
                'investor' => config("forum.business_sectors.{$item->business_sector}.0", $item->business_sector ?? '-'),
                'media' => 'Media',
                default => config("forum.institution_types.{$item->category_type}.0", $item->category_type ?? '-'),
            };

            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $item->reg_code);
            $sheet->setCellValue("C{$row}", strtoupper($item->type));
            $sheet->setCellValue("D{$row}", $item->full_name);
            $sheet->setCellValue("E{$row}", $item->job_title);
            $sheet->setCellValue("F{$row}", $item->organization);
            $sheet->setCellValue("G{$row}", $item->email);
            $sheet->setCellValue("H{$row}", "'".$item->phone);
            $sheet->setCellValue("I{$row}", $detailKategori);
            $sheet->setCellValue("J{$row}", strtoupper($item->attendance_type ?? 'LURING'));
            $sheet->setCellValue("K{$row}", $item->statusLabel());
            $sheet->setCellValue("L{$row}", $item->is_checked_in ? 'HADIR ('.($item->checked_in_at ? $item->checked_in_at->format('H:i') : '').')' : 'BELUM');
            $sheet->setCellValue("M{$row}", $item->created_at->format('Y-m-d H:i:s'));
            $sheet->setCellValue("N{$row}", $item->country);
            $sheet->setCellValue("O{$row}", $item->email_lang === 'en' ? 'English' : 'Indonesia');
            $sheet->setCellValue("P{$row}", $item->media_name);
            $sheet->setCellValue("Q{$row}", config("forum.media_types.{$item->media_type}.0", $item->media_type));
            $sheet->setCellValue("R{$row}", $item->media_desk);
            $sheet->setCellValue("S{$row}", $item->company_website);
            $sheet->setCellValue("T{$row}", $item->linkedin_url);
            $sheet->setCellValue("U{$row}", $item->is_operating_in_indonesia === null ? '' : ($item->is_operating_in_indonesia ? 'YA' : 'BELUM'));
            $sheet->setCellValue("V{$row}", implode(', ', $item->interested_sezs ?? []));
            $sheet->setCellValue("W{$row}", config("forum.info_sources.{$item->info_source}.0", $item->info_source));
            $sheet->setCellValue("X{$row}", $item->agrees_future_contact ? 'YA' : 'TIDAK');
            $sheet->setCellValue("Y{$row}", $item->companionOf?->attendeeLabel());
            $sheet->setCellValue("Z{$row}", $item->isOnsite() ? 'Daftar di tempat' : 'Formulir online');

            // Alternating zebra color
            if ($row % 2 == 0) {
                $sheet->getStyle("A{$row}:Z{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF8FAFC');
            }

            $row++;
        }

        // Auto-fit column widths
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output file using Laravel StreamedResponse
        $fileName = 'Pendaftar_Indonesia_SEZ_Business_Forum_2026_'.date('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
