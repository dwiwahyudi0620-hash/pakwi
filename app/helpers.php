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

if (! function_exists('hero_info_items')) {
    /**
     * Baris info ringkas di bawah foto hero beranda.
     * Tersimpan JSON di setting hero_info; kosong/rusak = nilai awal.
     *
     * @return array<int, array{label:string,value:string,highlight:bool,visible:bool}>
     */
    function hero_info_items(): array
    {
        $default = [
            ['label' => 'Bidang', 'value' => 'KKA & Informatika', 'highlight' => false, 'visible' => true],
            ['label' => 'Sejak', 'value' => '2008', 'highlight' => false, 'visible' => true],
            ['label' => 'Pendidikan', 'value' => 'S2 Pendidikan Bisnis FEB UM', 'highlight' => false, 'visible' => true],
            ['label' => 'Predikat S2', 'value' => 'Wisudawan Terbaik · IPK 4,00', 'highlight' => true, 'visible' => true],
            ['label' => 'Networking', 'value' => 'MTCNA · MTCRE', 'highlight' => false, 'visible' => true],
        ];
        $raw = setting('hero_info');
        if (! $raw) return $default;
        $items = json_decode($raw, true);
        if (! is_array($items)) return $default;
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) continue;
            $label = trim((string) ($item['label'] ?? ''));
            $value = trim((string) ($item['value'] ?? ''));
            if ($label === '' && $value === '') continue;
            $out[] = ['label'=>$label,'value'=>$value,'highlight'=>!empty($item['highlight']),'visible'=>!isset($item['visible']) || !empty($item['visible'])];
        }
        return $out ?: $default;
    }
}
