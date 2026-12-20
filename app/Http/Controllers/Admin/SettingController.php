<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    protected array $fields = [
        'site' => ['site_name', 'site_title', 'tagline', 'hero_title', 'hero_subtitle', 'hero_text', 'profile_photo_url', 'cv_url', 'location'],
        'stats' => ['stat_teaching_years', 'stat_teaching_label', 'stat_apps', 'stat_apps_label', 'stat_students', 'stat_students_label', 'stat_roles', 'stat_roles_label'],
        'contact' => ['email', 'whatsapp'],
        'social' => ['instagram', 'facebook', 'youtube', 'tiktok', 'x', 'linkedin', 'github'],
        'ai' => ['ai_provider', 'ai_model', 'ai_style', 'ai_length'],
        'seo' => ['seo_description'],
    ];

    public function index()
    {
        $settings = Setting::allAsArray();
        unset($settings[GeminiService::KEY_SETTING]);

        return view('admin.settings.index', [
            'settings' => $settings,
            'aiConfigured' => GeminiService::configured(),
            'aiKeyHint' => GeminiService::keyHint(),
            'aiKeySource' => GeminiService::keySource(),
            'aiHasStoredKey' => GeminiService::hasStoredKey(),
        ]);
    }

    public function update(Request $request)
    {
        $group = $request->input('group', 'site');
        $keys = $this->fields[$group] ?? [];

        if ($group === 'ai') {
            $request->validate([
                'gemini_api_key' => ['nullable', 'string', 'min:20', 'max:200', 'regex:/^\S+$/'],
            ], [
                'gemini_api_key.min' => 'API key Gemini tampak terlalu pendek. Periksa kembali kunci yang ditempel.',
                'gemini_api_key.regex' => 'API key Gemini tidak boleh mengandung spasi. Tempel kunci saja, tanpa teks lain.',
            ]);
        }

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key), $group);
        }

        // Kolom kunci kosong = kunci lama tidak diubah.
        if ($group === 'ai' && filled($request->input('gemini_api_key'))) {
            GeminiService::saveKey((string) $request->input('gemini_api_key'));
        }

        // Saklar auto-post (disimpan; posting otomatis butuh kredensial — lihat catatan di UI)
        foreach (['auto_post_instagram', 'auto_post_facebook', 'auto_post_whatsapp', 'auto_post_x'] as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->boolean($key) ? '1' : '0', 'social');
            }
        }

        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function testGemini()
    {
        $result = GeminiService::testConnection();

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function deleteGeminiKey()
    {
        GeminiService::deleteStoredKey();

        return back()->with('success', 'API key Gemini yang tersimpan di pengaturan telah dihapus.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('success', 'Kata sandi berhasil diganti.');
    }
}
