<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Layanan AI pembuat draf berita via Google Gemini.
 * Kunci API dibaca dari env GEMINI_API_KEY (tidak pernah ditampilkan penuh di UI).
 * Bila kunci tidak ada, generate() mengembalikan error yang jelas — tidak pura-pura AI.
 */
class GeminiService
{
    public static function configured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    public static function keyHint(): ?string
    {
        $key = (string) config('services.gemini.key');
        if (! $key) {
            return null;
        }
        return substr($key, 0, 4) . '…' . substr($key, -4);
    }

    /**
     * @return array{ok: bool, title?: string, body?: string, excerpt?: string, hashtags?: string, error?: string}
     */
    public static function generateNewsDraft(string $topic, string $points, string $style = 'formal', string $length = 'sedang'): array
    {
        $key = (string) config('services.gemini.key');
        if (! $key) {
            return [
                'ok' => false,
                'error' => 'API key Gemini belum diatur. Tambahkan GEMINI_API_KEY di file .env server (atau minta pemilik mengisinya di Pengaturan → AI), lalu coba lagi.',
            ];
        }

        $model = config('services.gemini.model', 'gemini-2.5-flash');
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
            $response = Http::timeout(90)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                [
                    'contents' => [[
                        'parts' => [['text' => $prompt]],
                    ]],
                    'generationConfig' => ['temperature' => 0.7],
                ]
            )->withHeaders(['x-goog-api-key' => $key]);
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => 'Tidak dapat menghubungi Gemini: ' . $e->getMessage()];
        }

        if (! $response->successful()) {
            $msg = $response->json('error.message') ?? 'HTTP ' . $response->status();
            return ['ok' => false, 'error' => 'Gemini menolak permintaan: ' . $msg];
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
