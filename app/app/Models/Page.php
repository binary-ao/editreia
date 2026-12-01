<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    use HasSeo;

    protected $fillable = [
        'slug', 'title', 'subtitle', 'excerpt', 'body', 'image_id', 'is_published', 'is_system',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_system' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function primaryImage(): ?Media
    {
        return $this->image;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /** Página publicada pelo slug (ou null). */
    public static function findPublished(string $slug): ?self
    {
        return static::published()->with('image')->where('slug', $slug)->first();
    }
}
