<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'type', 'synopsis', 'genres', 'episodes', 'score',
        'aura', 'image_url', 'external_url',
    ];

    protected function casts(): array
    {
        return ['genres' => 'array', 'episodes' => 'integer', 'score' => 'decimal:1'];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'collection_media')->withTimestamps();
    }
}
