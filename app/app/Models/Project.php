<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'category_id', 'title', 'slug', 'client_name', 'show_client', 'location', 'year', 'period_label',
        'project_status', 'excerpt', 'description', 'challenge', 'solution', 'scope', 'technical_info',
        'cover_id', 'is_featured', 'is_illustrative', 'status', 'published_at', 'sort_order',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return [
            'show_client' => 'boolean',
            'is_featured' => 'boolean',
            'is_illustrative' => 'boolean',
            'project_status' => ProjectStatus::class,
            'year' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): ?Media
    {
        return $this->cover;
    }

    /** Cliente apenas quando a publicação foi autorizada. */
    public function publicClient(): ?string
    {
        return $this->show_client ? $this->client_name : null;
    }

    /** @return array<int, string> trabalhos executados */
    public function workList(): array
    {
        return lines_to_array($this->scope);
    }

    /** @return array<int, array{label: string, value: string}> */
    public function technicalList(): array
    {
        return collect(lines_to_array($this->technical_info))
            ->map(function (string $line) {
                [$label, $value] = array_pad(explode(':', $line, 2), 2, '');

                return ['label' => trim($label), 'value' => trim($value)];
            })
            ->filter(fn ($row) => $row['label'] !== '' && $row['value'] !== '')
            ->values()
            ->all();
    }

    /** Ano ou período apresentado ao público. */
    public function dateLabel(): ?string
    {
        return $this->period_label ?: ($this->year ? (string) $this->year : null);
    }
}
