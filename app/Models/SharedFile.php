<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SharedFile extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'category',
        'file_path', 'original_name', 'mime_type', 'size',
        'show_on_frontpage', 'download_count', 'sort_order',
    ];

    protected $casts = [
        'show_on_frontpage' => 'boolean',
        'size' => 'integer',
        'download_count' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (SharedFile $file) {
            if (empty($file->slug)) {
                $file->slug = static::uniqueSlug($file->title);
            }
        });
    }

    /** Route model binding memakai slug agar tautan unduhan mudah dibaca/dibagikan. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeVisible($query)
    {
        return $query->where('show_on_frontpage', true);
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berkas';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->size;
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        $units = ['KB', 'MB', 'GB'];
        $value = (float) $bytes;
        $unit = 'B';
        foreach ($units as $unit) {
            $value /= 1024;
            if ($value < 1024 || $unit === 'GB') {
                break;
            }
        }
        return number_format($value, $value >= 100 ? 0 : 1, ',', '.') . ' ' . $unit;
    }

    public function extension(): string
    {
        return strtolower(pathinfo((string) $this->original_name, PATHINFO_EXTENSION));
    }

    public function downloadUrl(): string
    {
        return route('files.download', $this);
    }
}
