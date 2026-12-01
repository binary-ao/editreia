<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Gera um slug único a partir do título quando o slug não é indicado.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $base = Str::slug($model->slug ?: $model->title) ?: Str::random(8);
            $model->slug = $model->uniqueSlug($base);
        });
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = Str::limit($base, 180, '');
        $i = 2;
        $query = fn (string $s) => static::query()
            ->when(method_exists($this, 'bootSoftDeletes'), fn ($q) => $q->withTrashed())
            ->where('slug', $s)
            ->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))
            ->exists();

        while ($query($slug)) {
            $slug = Str::limit($base, 175, '').'-'.$i++;
        }

        return $slug;
    }
}
