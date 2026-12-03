<?php

namespace App\Http\Controllers;

use App\Mail\InvitationResponseReceived;
use App\Mail\RepresentativeCurated;
use App\Models\Invitation;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CMS tamu undangan: antrean verifikasi isian dari link /und-vip dan /und-tamu,
 * penetapan kategori & tingkat kursi (atau pengalihan ke daring), rekap kursi, export.
 */
class AdminInvitationController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $invitations = $this->filteredQuery($request)
            ->with('companion')
            ->orderByRaw("CASE approval_status WHEN 'menunggu' THEN 0 WHEN 'disetujui' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE tier WHEN 'vvip' THEN 0 WHEN 'vip' THEN 1 ELSE 2 END")
            ->orderByDesc('responded_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.invitations', [
            'invitations' => $invitations,
            'metrics' => $this->metrics(),
            'seats' => $this->seatRecap(),
            'categories' => config('forum.invitation_categories'),
            'tiers' => config('forum.invitation_tiers'),
            'links' => config('forum.invitation_links'),
            'approvalStatuses' => config('forum.invitation_approval_statuses'),
            'live' => AdminLiveUpdateController::fingerprint(Invitation::query()),
        ]);
    }

    /**
     * Setujui satu isian sekaligus menetapkan kategori, tingkat kursi, dan kursi wakil (decision=approve),
     * atau setujui dengan mengalihkan kehadiran ke daring (decision=online).
     * Email hanya dikirim saat disetujui pertama kali atau saat dialihkan ke daring,
     * jadi menyimpan ulang kategori tidak mengirim email dobel.
     */
    public function decide(Request $request, Invitation $invitation): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $isRepresented = $invitation->rsvp_status === 'diwakilkan';
        $validated = $request->validateWithBag('decision'.$invitation->id, [
            'decision' => ['required', Rule::in($invitation->rsvp_status === 'tidak_hadir' ? ['approve'] : ['approve', 'online'])],
            'category' => ['required', Rule::in(array_keys(config('forum.invitation_categories')))],
            'tier' => ['required', Rule::in(array_keys(config('forum.invitation_tiers')))],
            'rep_tier' => [$isRepresented ? 'required' : 'nullable', Rule::in(array_keys(config('forum.invitation_tiers')))],
            'protocol_order' => ['nullable', 'integer', 'min:1', 'max:999'],
            'committee_notes' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'decision' => 'Keputusan', 'category' => 'Kategori', 'tier' => 'Tingkat kursi', 'rep_tier' => 'Kursi perwakilan',
            'protocol_order' => 'Urutan protokol', 'committee_notes' => 'Catatan panitia',
        ]);

        $toOnline = $validated['decision'] === 'online';
        $wasApproved = $invitation->isApproved();
        $movedOnline = $toOnline && $invitation->attendance_mode !== 'daring';

        $invitation->update([
            'category' => $validated['category'],
            'tier' => $validated['tier'],
            'protocol_order' => $validated['protocol_order'] ?? null,
            'committee_notes' => $validated['committee_notes'] ?? null,
            'approval_status' => 'disetujui',
            'attendance_mode' => $toOnline ? 'daring' : $invitation->attendance_mode,
            'decided_at' => $wasApproved && ! $movedOnline ? $invitation->decided_at : now(),
        ] + ($isRepresented ? [
            'curation_status' => 'terkurasi',
            'rep_tier' => $validated['rep_tier'],
            'curated_at' => $invitation->curated_at ?? now(),
        ] : []));

        $notify = ! $wasApproved || $movedOnline;

        if ($notify) {
            foreach ($invitation->inviteeAndAideEmails() as $recipient) {
                // Wakil yang sekaligus satu-satunya kontak cukup menerima email khusus wakil di bawah
                if ($isRepresented && strcasecmp($recipient, (string) $invitation->rep_email) === 0) {
                    continue;
                }
                Mail::to($recipient)->queue(new InvitationResponseReceived($invitation));
            }

            if ($isRepresented && $invitation->rep_email) {
                Mail::to($invitation->rep_email)->queue(new RepresentativeCurated($invitation));
            }
        }

        // Pendamping/ajudan VIP yang sudah mendaftar umum ikut disetujui (hanya bila tamu hadir luring)
        $companion = $invitation->companion()->first();
        $companionApproved = $companion?->followCompanionHostApproval() ?? false;

        Log::info("Invitation {$invitation->id} approved as {$invitation->category}/{$invitation->tier}".($toOnline ? ' (online)' : '').'.');

        $message = match (true) {
            $movedOnline => "Isian {$invitation->full_name} disetujui dan dialihkan ke daring. Email pemberitahuan masuk antrean.",
            ! $wasApproved => "Isian {$invitation->full_name} disetujui. Email konfirmasi masuk antrean.",
            default => "Data {$invitation->full_name} diperbarui (tanpa email baru).",
        };
        if ($companionApproved) {
            $message .= " Pendamping {$companion->full_name} ikut disetujui dan menerima kode registrasi.";
        }

        return back()->with('success', $message);
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $name = $invitation->full_name;
        $invitation->delete();

        return back()->with('success', "Isian {$name} dihapus.");
    }

    public function export(Request $request): StreamedResponse|RedirectResponse
    {
        if (! session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $items = $this->filteredQuery($request)->with('companion')->orderBy('tier')->orderByRaw('protocol_order IS NULL, protocol_order')->get();

        $headers = ['No', 'Verifikasi', 'Link', 'Kategori', 'Tingkat', 'Urutan Protokol', 'Nama', 'Jabatan', 'Instansi', 'Jenis Institusi', 'Email', 'No HP', 'Bahasa Email',
            'Jawaban', 'Hadir Daring/Luring', 'Pendamping', 'Kebutuhan Khusus', 'Nama Wakil', 'Jabatan Wakil',
            'Peran Wakil', 'Email Wakil', 'HP Wakil', 'Kursi Wakil', 'Ajudan/Protokol', 'HP Ajudan', 'Email Ajudan',
            'Alasan Tidak Hadir', 'Minta Materi', 'Dijawab', 'Diputuskan', 'Check-in', 'Catatan Panitia'];

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Tamu Undangan');
        $sheet->fromArray($headers, null, 'A1');
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF16256F']],
        ]);

        foreach ($items->values() as $index => $item) {
            $needs = collect($item->special_needs ?? [])->map(fn (string $key): string => config("forum.special_needs.{$key}.0", $key));
            if ($item->special_needs_note) {
                $needs->push($item->special_needs_note);
            }

            $sheet->fromArray([[
                $index + 1, $item->approvalLabel(), $item->isOnsite() ? 'On-site' : '/und-'.$item->linkKey(), $item->categoryLabel(), Invitation::tierLabel($item->tier),
                $item->protocol_order, $item->full_name, $item->job_title, $item->organization,
                $item->institution_type ? config("forum.institution_types.{$item->institution_type}.0", $item->institution_type) : '',
                $item->email, $item->phone, $item->emailLang() === 'en' ? 'English' : 'Indonesia', $item->statusLabel(),
                in_array($item->rsvp_status, ['hadir', 'diwakilkan'], true) ? ucfirst($item->attendance_mode) : '',
                $item->linkKey() === 'vip' ? ($item->companion ? "{$item->companion->full_name} ({$item->companion->reg_code})" : '') : $item->companions_count,
                $needs->implode(', '),
                $item->rep_name, $item->rep_job_title, $item->rep_role, $item->rep_email, $item->rep_phone,
                $item->rep_tier ? Invitation::tierLabel($item->rep_tier) : '',
                $item->aide_name, $item->aide_phone, $item->aide_email, $item->decline_reason,
                $item->wants_materials ? 'YA' : '', $item->responded_at?->format('Y-m-d H:i'), $item->decided_at?->format('Y-m-d H:i'),
                $item->checked_in_at?->format('Y-m-d H:i'), $item->committee_notes,
            ]], null, 'A'.($index + 2), true);
        }

        for ($column = 1; $column <= count($headers); $column++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column))->setAutoSize(true);
        }

        $fileName = 'Tamu_Undangan_Indonesia_SEZ_Business_Forum_2026_'.now()->format('Ymd_His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet): void {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $fileName, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Invitation::query();

        if ($search = $request->input('search')) {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('full_name', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('aide_name', 'like', "%{$search}%")
                    ->orWhere('aide_email', 'like', "%{$search}%")
                    ->orWhere('rep_name', 'like', "%{$search}%");
            });
        }

        if (array_key_exists((string) $request->input('approval'), config('forum.invitation_approval_statuses'))) {
            $query->where('approval_status', $request->input('approval'));
        }

        if (array_key_exists((string) $request->input('link'), config('forum.invitation_links')) || $request->input('link') === Invitation::ONSITE_LINK) {
            $query->where('entry_link', $request->input('link'));
        }

        if (($category = $request->input('category')) && $category !== 'all') {
            $query->where('category', $category);
        }

        if (in_array($request->input('status'), ['hadir', 'diwakilkan', 'tidak_hadir'], true)) {
            $query->where('rsvp_status', $request->input('status'));
        }

        return $query;
    }

    /**
     * @return array<string, int>
     */
    private function metrics(): array
    {
        $approved = fn () => Invitation::where('approval_status', 'disetujui');

        return [
            'menunggu' => Invitation::where('approval_status', 'menunggu')->count(),
            'disetujui' => $approved()->count(),
            'daring' => $approved()->where('rsvp_status', '!=', 'tidak_hadir')->where('attendance_mode', 'daring')->count(),
            'hadir' => $approved()->where('rsvp_status', 'hadir')->count(),
            'diwakilkan' => $approved()->where('rsvp_status', 'diwakilkan')->count(),
            'tidak_hadir' => $approved()->where('rsvp_status', 'tidak_hadir')->count(),
        ];
    }

    /**
     * Rekap kursi luring per blok, hanya dari yang sudah disetujui: tamu hadir & wakil (menurut kursinya),
     * pendamping terpisah, ditambah pendaftar publik yang disetujui dan hadir luring.
     *
     * @return array<string, array{people: int, companions: int}>
     */
    private function seatRecap(): array
    {
        $recap = [];
        foreach (array_keys(config('forum.invitation_tiers')) as $tier) {
            $attending = Invitation::where('approval_status', 'disetujui')
                ->where('attendance_mode', 'luring')
                ->where(function (Builder $builder) use ($tier): void {
                    $builder->where(fn (Builder $q) => $q->where('rsvp_status', 'hadir')->where('tier', $tier))
                        ->orWhere(fn (Builder $q) => $q->where('rsvp_status', 'diwakilkan')->where('rep_tier', $tier));
                });

            $recap[$tier] = [
                'people' => (clone $attending)->count(),
                'companions' => (int) (clone $attending)->sum('companions_count'),
            ];
        }

        foreach (Registration::PUBLIC_TYPES as $type) {
            $recap[$type] = [
                'people' => Registration::where('type', $type)->where('status', 'approved')->where('attendance_type', 'luring')->count(),
                'companions' => 0,
            ];
        }

        return $recap;
    }
}
