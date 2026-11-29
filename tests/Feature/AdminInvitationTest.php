<?php

namespace Tests\Feature;

use App\Mail\RepresentativeCurated;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class AdminInvitationTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * Buat file Excel dengan susunan kolom seperti template resmi.
     *
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function templateUpload(array $rows): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Undangan');
        $sheet->fromArray([[
            'No', 'Kategori *', 'Tingkat', 'Nama Lengkap *', 'Jabatan *', 'Instansi *', 'Email', 'No HP', 'Bahasa Email',
            'Nama Ajudan/Protokol', 'HP Ajudan/Protokol', 'Email Ajudan/Protokol', 'Urutan Protokol', 'Catatan Panitia',
        ], ...$rows]);

        $path = tempnam(sys_get_temp_dir(), 'undangan').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile($path, 'undangan.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.invitations.index'))->assertRedirect(route('admin.login'));
    }

    public function test_import_creates_invitations_and_reports_problem_rows(): void
    {
        $file = $this->templateUpload([
            ['CONTOH', 'Pejabat Pemerintahan', '', 'Contoh Saja', 'Direktur', 'Kementerian Contoh', 'contoh@contoh.go.id', '', 'id', '', '', '', '', ''],
            [1, 'Pejabat Pemerintahan', '', 'Budi Santoso', 'Direktur', 'Kementerian A', 'budi@a.go.id', '+62811', 'id', '', '', '', 3, ''],
            [2, 'Pejabat Negara', '', 'Menteri B', 'Menteri', 'Kementerian B', '', '', '', 'Ajudan B', '+62812', 'ajudan@b.go.id', 1, ''],
            [3, 'Mitra MoU', '', 'Tanpa Tingkat', 'Direktur Utama', 'PT C', 'c@c.co.id', '', 'id', '', '', '', '', ''],
            [4, 'Pejabat Negara', '', 'Tanpa Ajudan', 'Menteri', 'Kementerian D', '', '', '', '', '', '', '', ''],
            [5, 'Pejabat Pemerintahan', '', 'Budi Ganda', 'Direktur', 'Kementerian A', 'BUDI@a.go.id', '', 'id', '', '', '', '', ''],
        ]);

        $this->asAdmin()->post(route('admin.invitations.import'), ['file' => $file])
            ->assertRedirect(route('admin.invitations.index'))
            ->assertSessionHas('import_report', fn (array $report) => $report['created'] === 2
                && count($report['errors']) === 2
                && count($report['duplicates']) === 1);

        $this->assertSame(2, Invitation::count());

        $minister = Invitation::where('full_name', 'Menteri B')->sole();
        $this->assertSame('pejabat_negara', $minister->category);
        $this->assertSame('vvip', $minister->tier);
        $this->assertSame(1, $minister->protocol_order);
        $this->assertSame('belum_menjawab', $minister->rsvp_status);
        $this->assertSame(40, strlen($minister->token));

        $this->assertSame('vip', Invitation::where('email', 'budi@a.go.id')->value('tier'));
        $this->assertDatabaseMissing('invitations', ['full_name' => 'Contoh Saja']);
    }

    public function test_manual_invitation_can_be_added(): void
    {
        $this->asAdmin()->post(route('admin.invitations.store'), [
            'category' => 'perwakilan_asing',
            'tier' => 'vip',
            'full_name' => 'H.E. Ambassador',
            'job_title' => 'Duta Besar',
            'organization' => 'Kedutaan Besar Contoh',
            'email' => 'embassy@contoh.org',
        ])->assertRedirect(route('admin.invitations.index'));

        $this->assertDatabaseHas('invitations', ['email' => 'embassy@contoh.org', 'tier' => 'vip', 'category' => 'perwakilan_asing']);
    }

    public function test_index_lists_invitations_with_status_filter(): void
    {
        Invitation::factory()->create(['full_name' => 'Sudah Hadir', 'rsvp_status' => 'hadir']);
        Invitation::factory()->create(['full_name' => 'Belum Jawab']);

        $this->asAdmin()->get(route('admin.invitations.index', ['status' => 'hadir']))
            ->assertOk()
            ->assertSee('Sudah Hadir')
            ->assertDontSee('Belum Jawab')
            ->assertSee('Rekap kursi hadir luring');
    }

    public function test_curating_representative_sends_second_email(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->representedPendingCuration()->create(['aide_email' => 'ajudan@kl.go.id']);

        $this->asAdmin()->post(route('admin.invitations.curate', $invitation->id), ['rep_tier' => 'vip'])->assertRedirect();

        $invitation->refresh();
        $this->assertSame('terkurasi', $invitation->curation_status);
        $this->assertSame('vip', $invitation->rep_tier);
        $this->assertSame('Terkurasi', $invitation->statusLabel());

        Mail::assertQueued(RepresentativeCurated::class, fn ($mail) => $mail->hasTo($invitation->rep_email));
        Mail::assertQueued(RepresentativeCurated::class, fn ($mail) => $mail->hasTo('ajudan@kl.go.id'));

        $html = (new RepresentativeCurated($invitation))->render();
        $this->assertStringContainsString('VIP', $html);
    }

    public function test_cannot_curate_invitation_that_is_not_represented(): void
    {
        Mail::fake();
        $invitation = Invitation::factory()->create(['rsvp_status' => 'hadir']);

        $this->asAdmin()->post(route('admin.invitations.curate', $invitation->id), ['rep_tier' => 'vip'])
            ->assertSessionHasErrors('curation');

        Mail::assertNothingOutgoing();
    }

    public function test_seat_recap_counts_attending_and_curated_by_tier(): void
    {
        Invitation::factory()->create(['tier' => 'vvip', 'rsvp_status' => 'hadir', 'companions_count' => 3]);
        Invitation::factory()->representedPendingCuration()->create(['tier' => 'vvip', 'curation_status' => 'terkurasi', 'rep_tier' => 'vip']);
        Invitation::factory()->representedPendingCuration()->create(['tier' => 'vvip']);

        $response = $this->asAdmin()->get(route('admin.invitations.index'))->assertOk();

        $seats = $response->viewData('seats');
        $this->assertSame(['people' => 1, 'companions' => 3], $seats['vvip']);
        $this->assertSame(1, $seats['vip']['people']);
    }

    public function test_export_downloads_excel(): void
    {
        Invitation::factory()->create();

        $this->asAdmin()->get(route('admin.invitations.export'))
            ->assertOk()
            ->assertDownload();
    }
}
