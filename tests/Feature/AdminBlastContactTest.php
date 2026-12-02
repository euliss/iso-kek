<?php

namespace Tests\Feature;

use App\Jobs\SendBlastDelivery;
use App\Mail\BlastMessage;
use App\Models\BlastCampaign;
use App\Models\BlastContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class AdminBlastContactTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * File .xlsx berisi baris-baris yang diberikan (baris pertama = judul kolom).
     *
     * @param  array<int, array<int, string>>  $rows
     */
    private function excel(array $rows): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->setTitle('Kontak')->fromArray($rows, null, 'A1');
        $path = tempnam(sys_get_temp_dir(), 'kontak').'.xlsx';
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile($path, 'kontak.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    public function test_guest_cannot_import_or_download_template(): void
    {
        $this->get(route('admin.blasts.contacts.template'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.blasts.contacts.import'))->assertRedirect(route('admin.login'));
    }

    public function test_template_downloads_as_xlsx(): void
    {
        $response = $this->asAdmin()->get(route('admin.blasts.contacts.template'));

        $response->assertOk();
        $this->assertStringContainsString('Template_Kontak_Blasting', (string) $response->headers->get('content-disposition'));
    }

    public function test_import_saves_valid_rows_and_reports_skipped_rows(): void
    {
        $file = $this->excel([
            ['Nama *', 'Jabatan', 'Instansi', 'Email *', 'Email Ajudan (CC)', 'Link (vip/tamu)', 'Bahasa (id/en)'],
            ['Dr. Budi', 'Direktur', 'PT Kawasan', 'BUDI@kawasan.co.id', 'sekre@kawasan.co.id', 'tamu', ''],
            ['Mr. Tanaka', 'Ambassador', 'Embassy of Japan', 'tanaka@embassy.test', '', 'https://iso.kek.go.id/und-vip', 'en'],
            ['', '', '', '', '', '', ''],
            ['Tanpa Email', 'Staf', 'PT X', '', '', '', ''],
            ['Email Salah', 'Staf', 'PT X', 'bukan-email', '', '', ''],
            ['Link Salah', 'Staf', 'PT X', 'link@x.test', '', 'vvvip', ''],
            ['Budi Ganda', 'Staf', 'PT X', 'budi@kawasan.co.id', '', '', ''],
        ]);

        $this->asAdmin()->post(route('admin.blasts.contacts.import'), ['list_name' => 'Undangan awal', 'file' => $file])
            ->assertRedirect()
            ->assertSessionHas('success', fn (string $message) => str_contains($message, '2 kontak baru'))
            ->assertSessionHas('import_issues', fn (array $issues) => count($issues) === 4
                && str_contains($issues[0], 'Baris 5') && str_contains($issues[3], 'baris 2'));

        $this->assertSame(2, BlastContact::count());

        $budi = BlastContact::where('email', 'budi@kawasan.co.id')->sole();
        $this->assertSame('tamu', $budi->link);
        $this->assertSame('id', $budi->lang);
        $this->assertSame('sekre@kawasan.co.id', $budi->cc_email);

        $tanaka = BlastContact::where('email', 'tanaka@embassy.test')->sole();
        $this->assertSame('vip', $tanaka->link);
        $this->assertSame(route('undangan.show', ['link' => 'vip', 'lang' => 'en']), $tanaka->rsvpLink());
    }

    public function test_reimporting_same_list_updates_instead_of_duplicating(): void
    {
        BlastContact::factory()->create(['list_name' => 'Undangan awal', 'email' => 'budi@kawasan.co.id', 'job_title' => 'Lama']);

        $this->asAdmin()->post(route('admin.blasts.contacts.import'), [
            'list_name' => 'Undangan awal',
            'file' => $this->excel([['Nama', 'Email', 'Jabatan'], ['Dr. Budi', 'budi@kawasan.co.id', 'Baru']]),
        ])->assertSessionHas('success', fn (string $message) => str_contains($message, '1 diperbarui'));

        $this->assertSame('Baru', BlastContact::sole()->job_title);
    }

    public function test_import_requires_name_and_email_columns(): void
    {
        $this->asAdmin()->post(route('admin.blasts.contacts.import'), [
            'list_name' => 'Undangan awal',
            'file' => $this->excel([['Jabatan', 'Instansi'], ['Direktur', 'PT X']]),
        ])->assertSessionHasErrors('file');

        $this->assertSame(0, BlastContact::count());
    }

    public function test_preview_and_send_to_imported_contacts_with_link_and_cc(): void
    {
        Queue::fake();
        BlastContact::factory()->create(['list_name' => 'Kementerian', 'email' => 'a@kl.go.id', 'cc_email' => 'ajudan@kl.go.id', 'link' => 'vip']);
        BlastContact::factory()->create(['list_name' => 'Asing', 'email' => 'b@embassy.test', 'link' => 'tamu', 'lang' => 'en']);

        $this->asAdmin()->postJson(route('admin.blasts.preview'), [
            'source' => 'contacts',
            'contact_lists' => ['Kementerian'],
            'subject' => 'Undangan {nama}',
            'body' => 'Silakan konfirmasi: {link}',
        ])
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('recipients.0.email', 'a@kl.go.id')
            ->assertJsonPath('recipients.0.cc', 'ajudan@kl.go.id')
            ->assertJsonPath('previews.0.html', fn (string $html) => str_contains($html, '/und-vip'));

        $this->asAdmin()->post(route('admin.blasts.send'), [
            'source' => 'contacts', 'subject' => 'Undangan', 'body' => 'Isi {link}', 'confirm_count' => 2,
        ])->assertRedirect();

        $campaign = BlastCampaign::sole();
        $this->assertStringContainsString('Kontak impor Excel', $campaign->audience);
        $this->assertSame(['contact', 'contact'], $campaign->deliveries()->pluck('recipient_type')->all());
        Queue::assertPushed(SendBlastDelivery::class, 2);
    }

    public function test_queued_email_to_contact_contains_language_specific_link(): void
    {
        Mail::fake();
        Queue::fake();
        $contact = BlastContact::factory()->create(['email' => 'b@embassy.test', 'link' => 'tamu', 'lang' => 'en']);

        $this->asAdmin()->post(route('admin.blasts.send'), [
            'source' => 'contacts', 'subject' => 'Invitation', 'body' => 'Please confirm: {link}', 'confirm_count' => 1,
        ]);

        (new SendBlastDelivery(BlastCampaign::sole()->deliveries()->sole()))->handle();

        Mail::assertSent(BlastMessage::class, fn (BlastMessage $mail) => $mail->hasTo($contact->email)
            && str_contains($mail->render(), '/und-tamu?lang=en'));
        $this->assertSame('sent', BlastCampaign::sole()->deliveries()->sole()->status);
    }

    public function test_deleting_list_removes_its_contacts_only(): void
    {
        BlastContact::factory()->count(2)->create(['list_name' => 'Hapus']);
        BlastContact::factory()->create(['list_name' => 'Simpan']);

        $this->asAdmin()->post(route('admin.blasts.contacts.destroy'), ['list_name' => 'Hapus'])->assertRedirect();

        $this->assertSame(['Simpan'], BlastContact::pluck('list_name')->all());
    }
}
