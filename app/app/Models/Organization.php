<?php

namespace App\Models;

use App\Enums\OrganizationType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cliente ou parceiro (coluna "type").
 */
class Organization extends Model
{
    protected $fillable = [
        'type', 'name', 'region', 'description', 'website', 'logo_id',
        'sort_order', 'is_published', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'type' => OrganizationType::class,
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function scopeOfType(Builder $query, OrganizationType $type): Builder
    {
        return $query->where('type', $type->value);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** Iniciais para o selo textual quando não existe logótipo. */
    public function monogram(): string
    {
        $words = collect(preg_split('/\s+/', $this->name))
            ->reject(fn ($w) => in_array(mb_strtolower($w), ['de', 'do', 'da', 'dos', 'das', 'e', '&', '-', '—'], true));

        return $words->take(3)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
