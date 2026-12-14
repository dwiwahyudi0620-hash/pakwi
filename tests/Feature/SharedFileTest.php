<?php

namespace Tests\Feature;

use App\Models\SharedFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SharedFileTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_dapat_mengunggah_berkas(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        $file = UploadedFile::fake()->create('aplikasi-uji.apk', 100, 'application/vnd.android.package-archive');

        $res = $this->actingAs($admin)->post(route('admin.files.store'), [
            'title' => 'Aplikasi Uji',
            'description' => 'APK uji',
            'category' => 'Aplikasi',
            'file' => $file,
            'show_on_frontpage' => '1',
            'sort_order' => 0,
        ]);

        $res->assertRedirect(route('admin.files.index'));
        $this->assertDatabaseCount('shared_files', 1);
        $record = SharedFile::first();
        $this->assertSame('aplikasi-uji', $record->slug);
        $this->assertTrue($record->show_on_frontpage);
        Storage::disk('local')->assertExists($record->file_path);
    }

    public function test_unduh_menaikkan_hitung_dan_menyajikan_isi(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('shared-files/x.txt', 'ISI-ASLI');
        $record = SharedFile::create([
            'title' => 'Dokumen Uji', 'slug' => 'dokumen-uji',
            'file_path' => 'shared-files/x.txt', 'original_name' => 'dokumen-uji.txt',
            'mime_type' => 'text/plain', 'size' => 8, 'show_on_frontpage' => true,
        ]);

        $res = $this->get(route('files.download', $record));
        $res->assertOk();
        $this->assertSame('ISI-ASLI', $res->streamedContent());
        $this->assertSame(1, $record->fresh()->download_count);
    }

    public function test_berkas_tersembunyi_tidak_muncul_di_daftar_tapi_tautan_unduh_tetap_jalan(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('shared-files/h.txt', 'RAHASIA');
        $hidden = SharedFile::create([
            'title' => 'Berkas Tersembunyi', 'slug' => 'berkas-tersembunyi',
            'file_path' => 'shared-files/h.txt', 'original_name' => 'tersembunyi.txt',
            'mime_type' => 'text/plain', 'size' => 7, 'show_on_frontpage' => false,
        ]);

        $this->get(route('files.index'))->assertDontSee('Berkas Tersembunyi');
        $this->get(route('home'))->assertDontSee('Berkas Tersembunyi');
        $this->get(route('files.download', $hidden))->assertOk();
    }

    public function test_update_mengganti_berkas_dan_destroy_menghapus_file(): void
    {
        Storage::fake('local');
        $admin = $this->admin();
        Storage::disk('local')->put('shared-files/lama.txt', 'LAMA');
        $record = SharedFile::create([
            'title' => 'Lama', 'slug' => 'lama',
            'file_path' => 'shared-files/lama.txt', 'original_name' => 'lama.txt',
            'mime_type' => 'text/plain', 'size' => 4, 'show_on_frontpage' => false,
        ]);
        $baru = UploadedFile::fake()->create('baru.pdf', 50, 'application/pdf');

        $this->actingAs($admin)->put(route('admin.files.update', $record), [
            'title' => 'Baru', 'file' => $baru, 'sort_order' => 0,
        ])->assertRedirect(route('admin.files.index'));
        Storage::disk('local')->assertMissing('shared-files/lama.txt');
        $record->refresh(); // judul berubah -> slug ikut berubah, muat ulang sebelum dipakai lagi
        $this->assertSame('baru.pdf', $record->original_name);

        $this->actingAs($admin)->delete(route('admin.files.destroy', $record))
            ->assertRedirect(route('admin.files.index'));
        $this->assertDatabaseCount('shared_files', 0);
        Storage::disk('local')->assertMissing($record->fresh()?->file_path ?? 'shared-files/baru.pdf');
    }

    public function test_tamu_tidak_bisa_masuk_admin_files(): void
    {
        $this->get(route('admin.files.index'))->assertRedirect(route('login'));
    }
}
