<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * Layanan AI pembuat draf berita via Google Gemini.
 * Kunci API utama disimpan terenkripsi di database pengaturan (diisi dari
 * Admin → Pengaturan → Pengaturan AI). Bila kosong, fallback ke env
 * GEMINI_API_KEY. Kunci tidak pernah ditampilkan utuh di UI/log.
 */
class GeminiService
{
    public const KEY_SETTING = 'ai_gemini_api_key_encrypted';

    public static function apiKey(): ?string
    {
        $encrypted = Setting::get(self::KEY_SETTING);
        if (filled($encrypted)) {
            try {
                $key = trim((string) Crypt::decryptString($encrypted));
                if ($key !== '') {
                    return $key;
                }
            } catch (\Throwable) {
                // Kunci tersimpan tidak bisa didekripsi (mis. APP_KEY berubah):
                // abaikan dan coba fallback env, jangan bocorkan isi tersimpan.
            }
        }

        $envKey = trim((string) config('services.gemini.key'));

        return $envKey !== '' ? $envKey : null;
    }

    /** Sumber kunci aktif: 'database', 'env', atau null bila belum diatur. */
    public static function keySource(): ?string
    {
        $encrypted = Setting::get(self::KEY_SETTING);
        if (filled($encrypted)) {
            try {
                if (trim((string) Crypt::decryptString($encrypted)) !== '') {
                    return 'database';
                }
            } catch (\Throwable) {
            }
        }

        return filled(config('services.gemini.key')) ? 'env' : null;
    }

    public static function hasStoredKey(): bool
    {
        return filled(Setting::get(self::KEY_SETTING));
    }

    public static function saveKey(string $key): void
    {
        Setting::set(self::KEY_SETTING, Crypt::encryptString(trim($key)), 'ai');
    }

    public static function deleteStoredKey(): void
    {
        Setting::set(self::KEY_SETTING, null, 'ai');
    }

    public static function model(): string
    {
        return Setting::get('ai_model') ?: config('services.gemini.model', 'gemini-2.5-flash');
    }

    public static function configured(): bool
    {
        return self::apiKey() !== null;
    }

    public static function keyHint(): ?string
    {
        $key = self::apiKey();
        if (! $key) {
            return null;
        }

        return '••••' . substr($key, -4);
    }

    /**
     * Uji kunci tersimpan dengan permintaan sangat kecil.
     *
     * @return array{ok: bool, message: string}
     */
    public static function testConnection(): array
    {
        $key = self::apiKey();
        if (! $key) {
            return ['ok' => false, 'message' => 'Tes gagal: API key Gemini belum diatur. Isi kolom API Key Gemini lalu Simpan Pengaturan AI.'];
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders(['x-goog-api-key' => $key])
                ->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/' . self::model() . ':generateContent',
                    [
                        'contents' => [['parts' => [['text' => 'Balas hanya: OK']]]],
                        'generationConfig' => ['temperature' => 0, 'maxOutputTokens' => 8],
                    ]
                );
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Tes gagal: tidak dapat menghubungi Gemini (' . self::safeError($e->getMessage(), $key) . ').'];
        }

        if (! $response->successful()) {
            $msg = $response->json('error.message') ?? ('HTTP ' . $response->status());

            return ['ok' => false, 'message' => 'Tes gagal: Gemini menolak kunci/permintaan (' . self::safeError((string) $msg, $key) . '). Periksa kunci dan model, lalu coba lagi.'];
        }

        return ['ok' => true, 'message' => 'Tes berhasil: koneksi Gemini aktif dengan model ' . self::model() . '.'];
    }

    protected static function safeError(string $message, string $key): string
    {
        return $key !== '' ? str_replace($key, '[kunci disembunyikan]', $message) : $message;
    }

    /**
     * @return array{ok: bool, title?: string, body?: string, excerpt?: string, hashtags?: string, error?: string}
     */
    public static function generateNewsDraft(string $topic, string $points, string $style = 'formal', string $length = 'sedang'): array
    {
        $key = self::apiKey();
        if (! $key) {
            return [
                'ok' => false,
                'error' => 'API key Gemini belum diatur. Isi kolom API Key Gemini di Admin → Pengaturan → Pengaturan AI, lalu coba lagi.',
            ];
        }

        $model = self::model();
        $styleText = $style === 'santai'
            ? 'Gaya bahasa santai dan hangat, seperti bercerita kepada rekan guru.'
            : 'Gaya bahasa formal dan profesional, cocok untuk berita sekolah/instansi.';
        $lengthText = match ($length) {
            'singkat' => '3 paragraf.',
            'panjang' => '6 paragraf.',
            default => '4-5 paragraf.',
        };

        $prompt = "Kamu adalah penulis berita sekolah Indonesia. Tulis draf berita berbahasa Indonesia yang natural berdasarkan topik dan poin berikut.\n\n"
            . "Topik: {$topic}\n"
            . "Poin-poin kegiatan: {$points}\n\n"
            . "Ketentuan:\n"
            . "- {$styleText}\n"
            . "- Panjang isi: {$lengthText}\n"
            . "- Jangan mengarang nama orang, tanggal, angka, atau kutipan yang tidak ada di poin.\n"
            . "- Bila ada informasi yang tidak tersedia, tulis secara umum tanpa mengarang detail.\n\n"
            . "Keluarkan HANYA dalam format berikut (tanpa teks lain):\n"
            . "JUDUL: <satu judul utama>\n"
            . "JUDUL_ALT: <dua judul alternatif, dipisah tanda | >\n"
            . "RINGKASAN: <ringkasan 1-2 kalimat>\n"
            . "ISI:\n<isi berita, paragraf dipisah baris kosong>\n"
            . "HASHTAG: <5-8 hashtag, dipisah spasi>";

        try {
            $response = Http::timeout(90)
                ->withHeaders(['x-goog-api-key' => $key])
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'contents' => [[
                            'parts' => [['text' => $prompt]],
                        ]],
                        'generationConfig' => ['temperature' => 0.7],
                    ]
                );
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Tidak dapat menghubungi Gemini: ' . self::safeError($e->getMessage(), $key)];
        }

        if (! $response->successful()) {
            $msg = $response->json('error.message') ?? 'HTTP ' . $response->status();
            return ['ok' => false, 'error' => 'Gemini menolak permintaan: ' . self::safeError((string) $msg, $key)];
        }

        $text = $response->json('candidates.0.content.parts.0.text') ?? '';
        if (! $text) {
            return ['ok' => false, 'error' => 'Gemini tidak mengembalikan teks. Coba lagi.'];
        }

        return array_merge(['ok' => true], self::parseDraft($text));
    }

    protected static function parseDraft(string $text): array
    {
        $get = function (string $label) use ($text): ?string {
            if (preg_match('/^' . $label . ':\s*(.+)$/m', $text, $m)) {
                return trim($m[1]);
            }
            return null;
        };

        $title = $get('JUDUL') ?? 'Draf Berita';
        $excerpt = $get('RINGKASAN');
        $hashtags = $get('HASHTAG');

        $body = $text;
        if (preg_match('/^ISI:\s*\n([\s\S]+?)(?:\nHASHTAG:|$)/m', $text, $m)) {
            $body = trim($m[1]);
        } else {
            // Fallback: buang baris-baris header
            $lines = array_values(array_filter(array_map('trim', explode("\n", $text)), function ($l) {
                return $l !== '' && ! preg_match('/^(JUDUL|JUDUL_ALT|RINGKASAN|ISI|HASHTAG):/', $l);
            }));
            $body = implode("\n\n", $lines);
        }

        return [
            'title' => $title,
            'body' => $body,
            'excerpt' => $excerpt,
            'hashtags' => $hashtags,
        ];
    }
}
