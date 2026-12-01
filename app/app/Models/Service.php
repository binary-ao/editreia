<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'body', 'highlights', 'icon', 'image_id',
        'sort_order', 'status', 'is_featured', 'published_at',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'sort_order' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }

    public function primaryImage(): ?Media
    {
        return $this->image;
    }

    /** @return array<int, string> */
    public function highlightList(): array
    {
        return lines_to_array($this->highlights);
    }
}
