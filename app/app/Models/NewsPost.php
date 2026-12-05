<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Notícia da secção Comunicação.
 */
class NewsPost extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'cover_id', 'status', 'published_at', 'is_featured',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function primaryImage(): ?Media
    {
        return $this->cover;
    }

    /** Mais recentes primeiro. */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Tempo de leitura estimado (minutos), a partir do texto. */
    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }
}
