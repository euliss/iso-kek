<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBrandImageTest extends TestCase
{
    use RefreshDatabase;

    private function asAdmin(): self
    {
        return $this->withSession(['admin_authenticated' => true]);
    }

    public function test_guest_cannot_change_images(): void
    {
        Storage::fake('public');

        $this->post(route('admin.landing.images.update', 'logo'), ['file' => UploadedFile::fake()->image('logo.png')])
            ->assertRedirect(route('admin.login'));
        $this->delete(route('admin.landing.images.destroy', 'logo'))->assertRedirect(route('admin.login'));

        $this->assertFalse(AppSetting::imageIsUploaded('logo'));
    }

    public function test_cms_tab_shows_all_images_with_default_state(): void
    {
        $this->asAdmin()->get(route('admin.landing.edit', ['bagian' => 'gambar']))->assertOk()
            ->assertSee('Logo berwarna')
            ->assertSee('Logo putih')
            ->assertSee('Banner / latar biru')
            ->assertSee('Favicon (ikon tab browser)')
            ->assertSee('img/logo-iso-2027.png', false)
            ->assertDontSee('Kembali ke bawaan</button>', false);
    }

    public function test_uploaded_images_replace_defaults_everywhere_and_can_be_removed(): void
    {
        Storage::fake('public');

        foreach (['logo' => 'logo.png', 'logo_white' => 'logo-putih.png', 'banner' => 'banner.jpg', 'favicon' => 'ikon.png'] as $image => $name) {
            $this->asAdmin()->post(route('admin.landing.images.update', $image), ['file' => UploadedFile::fake()->image($name, 400, 400)])
                ->assertRedirect()->assertSessionHasNoErrors();
        }

        $paths = collect(['logo', 'logo_white', 'banner', 'favicon'])->mapWithKeys(fn (string $image) => [$image => AppSetting::value('image_'.$image)]);
        $paths->each(fn (?string $path) => Storage::disk('public')->assertExists($path));

        $this->get('/')->assertOk()
            ->assertSee('storage/'.$paths['logo'], false)
            ->assertSee('storage/'.$paths['logo_white'], false)
            ->assertSee("background-image: url('".asset('storage/'.$paths['banner'])."')", false)
            ->assertSee('<link rel="icon" href="'.asset('storage/'.$paths['favicon']).'">', false)
            ->assertDontSee('img/logo-iso-2027.png', false);
        $this->get(route('daftar.show', 'umum'))->assertOk()->assertSee('storage/'.$paths['logo'], false);
        $this->asAdmin()->get(route('admin.landing.edit'))->assertOk()->assertSee('storage/'.$paths['logo_white'], false);
        $this->flushSession();
        $this->get(route('admin.login'))->assertOk()->assertSee('storage/'.$paths['logo_white'], false);

        $this->asAdmin()->delete(route('admin.landing.images.destroy', 'logo'))->assertRedirect();

        Storage::disk('public')->assertMissing($paths['logo']);
        $this->assertNull(AppSetting::value('image_logo'));
        $this->get('/')->assertSee('img/logo-iso-2027.png', false);
    }

    public function test_replacing_an_image_deletes_the_previous_upload(): void
    {
        Storage::fake('public');

        $this->asAdmin()->post(route('admin.landing.images.update', 'banner'), ['file' => UploadedFile::fake()->image('a.jpg', 1920, 600)]);
        $first = AppSetting::value('image_banner');
        $this->asAdmin()->post(route('admin.landing.images.update', 'banner'), ['file' => UploadedFile::fake()->image('b.jpg', 1920, 600)]);

        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists(AppSetting::value('image_banner'));
    }

    public function test_wrong_file_type_and_unknown_image_are_rejected(): void
    {
        Storage::fake('public');

        $this->asAdmin()->post(route('admin.landing.images.update', 'logo'), ['file' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml')])
            ->assertSessionHasErrors('file');
        $this->asAdmin()->post(route('admin.landing.images.update', 'banner'), ['file' => UploadedFile::fake()->image('besar.jpg')->size(5000)])
            ->assertSessionHasErrors('file');
        $this->asAdmin()->post('/'.config('app.admin_path').'/tampilan/gambar/lainnya', ['file' => UploadedFile::fake()->image('x.png')])
            ->assertNotFound();

        $this->assertFalse(AppSetting::imageIsUploaded('logo'));
        $this->assertFalse(AppSetting::imageIsUploaded('banner'));
    }
}
