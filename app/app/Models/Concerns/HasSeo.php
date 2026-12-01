<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Campos SEO comuns: meta_title, meta_description, og_image_id, robots_index, canonical_url.
 */
trait HasSeo
{
    public function initializeHasSeo(): void
    {
        $this->mergeCasts(['robots_index' => 'boolean']);
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function seoDescription(): ?string
    {
        $fallback = $this->excerpt ?? null;

        return $this->meta_description ?: ($fallback ? Str::limit(strip_tags($fallback), 160) : null);
    }

    /** Imagem para Open Graph: a específica de SEO ou a imagem principal do conteúdo. */
    public function seoImage(): ?Media
    {
        return $this->ogImage ?? $this->primaryImage();
    }

    abstract public function primaryImage(): ?Media;
}
