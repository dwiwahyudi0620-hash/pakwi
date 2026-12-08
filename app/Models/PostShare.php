<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostShare extends Model
{
    protected $fillable = [
        'post_id', 'platform', 'status', 'caption', 'shared_url', 'shared_at',
    ];

    protected $casts = ['shared_at' => 'datetime'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public static function platforms(): array
    {
        return [
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'whatsapp' => 'WhatsApp',
            'x' => 'X (Twitter)',
        ];
    }

    public static function ensureFor(Post $post): void
    {
        foreach (array_keys(static::platforms()) as $platform) {
            $share = static::firstOrCreate(
                ['post_id' => $post->id, 'platform' => $platform],
                ['status' => 'belum', 'caption' => $post->caption()]
            );
            if (empty($share->caption)) {
                $share->update(['caption' => $post->caption()]);
            }
        }
    }
}
