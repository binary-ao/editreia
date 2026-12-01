<?php

namespace App\Models;

use App\Enums\BlockGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pequenos blocos institucionais geridos no CMS: valores, diferenciais, processo,
 * credenciais (alvarás) e indicadores.
 */
class ContentBlock extends Model
{
    protected $fillable = [
        'group', 'title', 'subtitle', 'body', 'icon', 'value', 'media_id', 'sort_order', 'is_published', 'notes',
    ];

    protected function casts(): array
    {
        return ['group' => BlockGroup::class, 'is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Blocos publicados de um grupo, ordenados. */
    public static function forGroup(BlockGroup $group): Collection
    {
        return static::published()->where('group', $group->value)->ordered()->get();
    }
}
