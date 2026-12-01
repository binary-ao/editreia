<?php

namespace App\Models\Concerns;

use App\Enums\PublishStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * Conteúdos com estado rascunho/publicado (serviços, projectos).
 */
trait Publishable
{
    public function initializePublishable(): void
    {
        $this->mergeCasts([
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ]);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where($this->getTable().'.status', PublishStatus::Published->value)
            ->where(fn (Builder $q) => $q->whereNull($this->getTable().'.published_at')
                ->orWhere($this->getTable().'.published_at', '<=', now()));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function isPublished(): bool
    {
        return $this->status === PublishStatus::Published
            && ($this->published_at === null || $this->published_at->lte(now()));
    }

    /** Garante a data de publicação na primeira publicação. */
    public static function bootPublishable(): void
    {
        static::saving(function ($model) {
            if ($model->status === PublishStatus::Published && $model->published_at === null) {
                $model->published_at = now();
            }
        });
    }
}
