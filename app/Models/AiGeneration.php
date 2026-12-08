<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGeneration extends Model
{
    protected $fillable = [
        'topic', 'points', 'model', 'provider', 'status', 'post_id', 'result_summary',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
