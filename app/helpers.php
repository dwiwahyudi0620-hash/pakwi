<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('social_links')) {
    /**
     * Tautan sosial yang sudah diisi pemilik (kosong = belum diisi, jangan tampilkan).
     *
     * @return array<string, string>
     */
    function social_links(): array
    {
        $map = [
            'github' => 'GitHub',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'tiktok' => 'TikTok',
            'x' => 'X',
            'linkedin' => 'LinkedIn',
        ];
        $out = [];
        foreach ($map as $key => $label) {
            $url = setting($key);
            if ($url) {
                $out[$key] = $url;
            }
        }
        return $out;
    }
}
