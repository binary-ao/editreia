<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Dados SEO de uma página (title, description, canonical, OG, robots).
 */
class Seo
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?Media $image = null,
        public ?string $canonical = null,
        public bool $index = true,
        public string $type = 'website',
    ) {}

    public static function make(?string $title = null, ?string $description = null, ?Media $image = null): self
    {
        return new self($title, $description, $image);
    }

    /** A partir de um modelo com HasSeo (serviço, projecto, página). */
    public static function forModel(Model $model, string $type = 'article'): self
    {
        return new self(
            title: $model->seoTitle(),
            description: $model->seoDescription(),
            image: $model->seoImage(),
            canonical: $model->canonical_url ?: null,
            index: (bool) $model->robots_index,
            type: $type,
        );
    }

    public function fullTitle(): string
    {
        $default = setting('seo.default_title', setting('company.name', 'EDITREIA'));

        return $this->title ? Str::limit($this->title, 60, '').setting('seo.title_suffix', ' | EDITREIA') : $default;
    }

    public function metaDescription(): ?string
    {
        $text = $this->description ?: setting('seo.default_description');

        return $text ? Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text))), 160) : null;
    }

    public function imageUrl(): ?string
    {
        $media = $this->image ?? setting_media('seo.og_image');

        return $media ? $media->url(isset($media->variants['medium']) ? 'medium' : 'original') : asset('icon-512.png');
    }

    public function robots(): string
    {
        $globalIndex = (bool) (int) setting('seo.robots_index', '1');

        return ($this->index && $globalIndex) ? 'index, follow' : 'noindex, nofollow';
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?: url()->current();
    }
}
