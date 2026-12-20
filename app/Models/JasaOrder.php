<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JasaOrder extends Model
{
    /** Status pesanan jasa portofolio, urut alur pengerjaan. */
    public const STATUSES = [
        'baru' => 'Baru',
        'dihubungi' => 'Dihubungi',
        'dp50' => 'DP 50%',
        'pengerjaan' => 'Pengerjaan',
        'pelunasan' => 'Pelunasan',
        'online' => 'Online',
        'selesai' => 'Selesai',
        'batal' => 'Batal',
    ];

    /** Status yang masih berjalan (belum selesai/batal). */
    public const ACTIVE_STATUSES = ['baru', 'dihubungi', 'dp50', 'pengerjaan', 'pelunasan', 'online'];

    protected $fillable = [
        'name', 'contact', 'package_slug', 'package_name', 'addons',
        'message', 'status', 'admin_note', 'total_price', 'archived_at',
    ];

    protected $casts = [
        'addons' => 'array',
        'total_price' => 'integer',
        'archived_at' => 'datetime',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }
}
