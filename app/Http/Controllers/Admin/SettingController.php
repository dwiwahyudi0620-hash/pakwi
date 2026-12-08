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
        return view('admin.settings.index', [
            'settings' => Setting::allAsArray(),
            'aiConfigured' => GeminiService::configured(),
            'aiKeyHint' => GeminiService::keyHint(),
        ]);
    }

    public function update(Request $request)
    {
        $group = $request->input('group', 'site');
        $keys = $this->fields[$group] ?? [];
        foreach ($keys as $key) {
            Setting::set($key, $request->input($key), $group);
        }

        // Saklar auto-post (disimpan; posting otomatis butuh kredensial — lihat catatan di UI)
        foreach (['auto_post_instagram', 'auto_post_facebook', 'auto_post_whatsapp', 'auto_post_x'] as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->boolean($key) ? '1' : '0', 'social');
            }
        }

        return back()->with('success', 'Pengaturan disimpan.');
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
