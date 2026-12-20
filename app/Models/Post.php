<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'category', 'status',
        'published_at', 'cover_image', 'author', 'ai_generated',
        'ai_topic', 'ai_model', 'hashtags',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'ai_generated' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (empty($post->excerpt) && ! empty($post->body)) {
                $post->excerpt = Str::limit(strip_tags($post->body), 160);
            }
        });
    }

    public function shares(): HasMany
    {
        return $this->hasMany(PostShare::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && $this->published_at
            && $this->published_at->isPast();
    }

    public function shareFor(string $platform): ?PostShare
    {
        return $this->shares->firstWhere('platform', $platform);
    }

    public function caption(): string
    {
        $parts = [$this->title];
        if ($this->excerpt) {
            $parts[] = $this->excerpt;
        }
        $parts[] = url('/berita/' . $this->slug);
        if ($this->hashtags) {
            $parts[] = $this->hashtags;
        }
        return implode("\n\n", $parts);
    }

    public function shareUrl(string $platform): string
    {
        $u = urlencode(url('/berita/' . $this->slug));
        $t = urlencode($this->title);
        return match ($platform) {
            'whatsapp' => "https://wa.me/?text={$t}%20{$u}",
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$u}",
            'x' => "https://twitter.com/intent/tweet?text={$t}&url={$u}",
            default => url('/berita/' . $this->slug),
        };
    }

    /**
     * Isi berita disimpan apa adanya bila teks biasa; bila berisi HTML
     * (dari editor WYSIWYG), dibersihkan dulu dari tag/atribut berbahaya.
     */
    public function setBodyAttribute($value): void
    {
        $value = (string) $value;
        if (static::looksLikeHtml($value)) {
            $value = static::sanitizeHtml($value);
        }
        $this->attributes['body'] = $value;
    }

    /**
     * Apakah isi mengandung tag HTML sungguhan (mis. <div>, <br>, <strong>,
     * <a href="...">)? Pola lama hanya mengenali tag satu huruf, sehingga
     * <div>/<br> dari editor dianggap teks biasa dan tampil literal.
     */
    public static function looksLikeHtml(string $value): bool
    {
        return (bool) preg_match('/<\/?[a-z][a-z0-9]*(\s[^>]*)?\/?>/i', $value);
    }

    /**
     * HTML siap tampil di halaman publik. Berita lama (teks biasa) tetap
     * ditampilkan dengan baris baru; berita baru (HTML editor) ditampilkan
     * sebagai HTML yang sudah dibersihkan.
     */
    public function renderedBody(): string
    {
        $body = (string) ($this->body ?? '');
        if (static::looksLikeHtml($body)) {
            return static::linkifyHtml(static::sanitizeHtml($body));
        }
        return static::linkifyHtml(nl2br(e($body)));
    }

    /**
     * Ubah URL polos (https://...) di teks menjadi tautan yang bisa diklik.
     * Hanya menyentuh simpul teks di luar <a>/<code>/<pre>, jadi HTML yang
     * sudah dibersihkan tidak rusak dan tidak membuka celah XSS.
     */
    public static function linkifyHtml(string $html): string
    {
        if (! str_contains($html, 'http')) {
            return $html;
        }

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $textNodes = iterator_to_array($xpath->query('//text()[not(ancestor::a) and not(ancestor::code) and not(ancestor::pre)]'));
        foreach ($textNodes as $node) {
            $text = $node->nodeValue;
            if (! preg_match('/https?:\/\/[^\s<>"\']+/', $text)) {
                continue;
            }
            $fragment = $dom->createDocumentFragment();
            $parts = preg_split('/(https?:\/\/[^\s<>"\']+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($parts as $part) {
                if ($part === '') {
                    continue;
                }
                if (preg_match('/^https?:\/\//', $part)) {
                    // Tanda baca di akhir kalimat bukan bagian URL.
                    $trailing = '';
                    while ($part !== '' && str_contains('.,;:!?)', substr($part, -1))) {
                        $trailing = substr($part, -1) . $trailing;
                        $part = substr($part, 0, -1);
                    }
                    $a = $dom->createElement('a');
                    $a->setAttribute('href', $part);
                    $a->setAttribute('rel', 'noopener');
                    $a->appendChild($dom->createTextNode($part));
                    $fragment->appendChild($a);
                    if ($trailing !== '') {
                        $fragment->appendChild($dom->createTextNode($trailing));
                    }
                } else {
                    $fragment->appendChild($dom->createTextNode($part));
                }
            }
            $node->parentNode->replaceChild($fragment, $node);
        }

        $out = preg_replace('/^<\?xml[^?]*\?>\s*/', '', (string) $dom->saveHTML());
        return trim((string) $out);
    }

    /**
     * Bersihkan HTML: hanya tag & atribut aman yang dipertahankan,
     * tag berbahaya dihapus beserta isinya, tag lain dibuka bungkusnya.
     */
    public static function sanitizeHtml(string $html): string
    {
        $allowedTags = ['p', 'br', 'h1', 'h2', 'h3', 'blockquote', 'ul', 'ol', 'li', 'a', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'code', 'pre', 'img', 'figure', 'figcaption', 'div', 'hr', 'span'];
        $dangerousTags = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'link', 'meta', 'base', 'title', 'video', 'audio', 'source', 'track', 'canvas', 'svg', 'math', 'noscript', 'template', 'head', 'body', 'html'];
        $allowedAttrs = [
            'a' => ['href', 'title'],
            'img' => ['src', 'alt', 'title', 'width', 'height'],
            'figure' => ['class'],
            'figcaption' => ['class'],
            'div' => ['class'],
            'span' => ['class'],
        ];

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);

        foreach ($dangerousTags as $tag) {
            $nodes = iterator_to_array($xpath->query('//' . $tag));
            foreach ($nodes as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        $nodes = iterator_to_array($xpath->query('//*'));
        foreach ($nodes as $node) {
            $tag = strtolower($node->nodeName);
            if (! in_array($tag, $allowedTags, true)) {
                $fragment = $dom->createDocumentFragment();
                while ($node->firstChild) {
                    $fragment->appendChild($node->firstChild);
                }
                if ($node->parentNode) {
                    $node->parentNode->replaceChild($fragment, $node);
                }
            }
        }

        $nodes = iterator_to_array($xpath->query('//*'));
        foreach ($nodes as $node) {
            $tag = strtolower($node->nodeName);
            $allowed = $allowedAttrs[$tag] ?? [];
            $toRemove = [];
            foreach ($node->attributes as $attr) {
                $name = strtolower($attr->nodeName);
                $value = trim($attr->nodeValue);
                if (str_starts_with($name, 'on') || ! in_array($name, $allowed, true)) {
                    $toRemove[] = $attr->nodeName;
                    continue;
                }
                if (in_array($name, ['href', 'src'], true)) {
                    $lower = strtolower($value);
                    $ok = str_starts_with($lower, 'http://') || str_starts_with($lower, 'https://')
                        || str_starts_with($lower, '/') || str_starts_with($lower, '#')
                        || str_starts_with($lower, 'mailto:') || str_starts_with($lower, 'tel:')
                        || ($tag === 'img' && preg_match('/^data:image\/(png|jpe?g|gif|webp);/', $lower));
                    if (! $ok) {
                        $toRemove[] = $attr->nodeName;
                    }
                }
            }
            foreach ($toRemove as $name) {
                $node->removeAttribute($name);
            }
        }

        $out = preg_replace('/^<\?xml[^?]*\?>\s*/', '', (string) $dom->saveHTML());
        return trim((string) $out);
    }
}
