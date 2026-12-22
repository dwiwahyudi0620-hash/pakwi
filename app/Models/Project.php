<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'kind', 'category', 'description', 'body',
        'url', 'repo_url', 'year', 'role', 'tech', 'impact', 'status',
        'platform', 'featured', 'is_public', 'sort_order', 'icon', 'image',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'is_public' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeApps($query)
    {
        return $query->where('kind', 'app');
    }

    public function scopePortfolio($query)
    {
        return $query->where('kind', 'portfolio');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'online' => 'Online',
            'beta' => 'Beta',
            'internal' => 'Internal',
            'development' => 'Dalam Pengembangan',
            default => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'online' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            'beta' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            'internal' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
            'development' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            default => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        };
    }

    /** Kelompok tampilan portofolio menurut jenis karya. */
    public static function groupOrder(): array
    {
        return [
            'Pendidikan & Pembelajaran',
            'Pemerintahan & Layanan Publik',
            'Sistem Informasi & Administrasi',
            'Komunitas & Pelatihan',
            'Aplikasi Umum',
        ];
    }

    public function groupLabel(): string
    {
        return match ($this->category) {
            'Belajar', 'Game', 'Media Belajar', 'Ujian', 'Lomba', 'Perpustakaan' => 'Pendidikan & Pembelajaran',
            'Sistem Pemerintah' => 'Pemerintahan & Layanan Publik',
            'Aplikasi Sekolah', 'Administrasi' => 'Sistem Informasi & Administrasi',
            'Pelatihan/Komunitas' => 'Komunitas & Pelatihan',
            default => 'Aplikasi Umum',
        };
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http') ? $this->image : asset(ltrim($this->image, '/'));
    }
}
