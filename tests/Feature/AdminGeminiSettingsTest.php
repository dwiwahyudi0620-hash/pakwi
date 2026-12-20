<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminGeminiSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        config(['services.gemini.key' => null]);
    }

    public function test_admin_can_save_encrypted_key_and_page_never_shows_it(): void
    {
        $fakeKey = 'AIzaSyUjiPalsuUntukTesSaja1234567890';

        $this->actingAs($this->admin)->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('API Key Gemini')
            ->assertSee('Tes Koneksi Gemini')
            ->assertSee('belum diatur');

        $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'group' => 'ai',
            'ai_provider' => 'gemini',
            'ai_model' => 'gemini-2.5-flash',
            'ai_style' => 'formal',
            'ai_length' => 'sedang',
            'gemini_api_key' => $fakeKey,
        ])->assertRedirect()->assertSessionHas('success');

        $stored = Setting::where('key', GeminiService::KEY_SETTING)->value('value');
        $this->assertNotSame($fakeKey, $stored);
        $this->assertStringNotContainsString($fakeKey, (string) $stored);
        $this->assertSame($fakeKey, Crypt::decryptString($stored));
        $this->assertSame('••••7890', GeminiService::keyHint());

        $this->actingAs($this->admin)->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('API key Gemini teratur')
            ->assertSee('••••7890')
            ->assertDontSee($fakeKey)
            ->assertSee('Hapus Kunci');

        // Kolom kosong tidak mengubah kunci lama.
        $this->actingAs($this->admin)->post(route('admin.settings.update'), [
            'group' => 'ai',
            'ai_provider' => 'gemini',
            'ai_model' => 'gemini-2.5-flash',
            'ai_style' => 'formal',
            'ai_length' => 'sedang',
            'gemini_api_key' => '',
        ])->assertRedirect();
        $this->assertSame($fakeKey, GeminiService::apiKey());
    }

    public function test_test_connection_empty_and_wrong_key_fail_honestly(): void
    {
        $this->actingAs($this->admin)->post(route('admin.settings.gemini.test'))
            ->assertRedirect()
            ->assertSessionHas('error', fn ($m) => str_contains($m, 'belum diatur'));

        GeminiService::saveKey('AIzaSyKunciSalahUntukTes1234567890');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'error' => ['message' => 'API key not valid. Please pass a valid API key.'],
        ], 400)]);

        $this->actingAs($this->admin)->post(route('admin.settings.gemini.test'))
            ->assertRedirect()
            ->assertSessionHas('error', fn ($m) => str_contains($m, 'Tes gagal') && ! str_contains($m, 'AIzaSyKunciSalah'));
    }

    public function test_test_connection_success_and_delete_key(): void
    {
        GeminiService::saveKey('AIzaSyKunciUjiBerhasil1234567890');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => 'OK']]]]],
        ], 200)]);

        $this->actingAs($this->admin)->post(route('admin.settings.gemini.test'))
            ->assertRedirect()
            ->assertSessionHas('success', fn ($m) => str_contains($m, 'Tes berhasil'));

        $this->actingAs($this->admin)->delete(route('admin.settings.gemini.key.destroy'))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNull(GeminiService::apiKey());
        $this->assertFalse(GeminiService::configured());
    }

    public function test_guest_cannot_manage_key(): void
    {
        $this->get(route('admin.settings.index'))->assertRedirect(route('login'));
        $this->post(route('admin.settings.gemini.test'))->assertRedirect(route('login'));
        $this->delete(route('admin.settings.gemini.key.destroy'))->assertRedirect(route('login'));
    }
}
