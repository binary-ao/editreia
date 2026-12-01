<?php

namespace App\Models;

use App\Enums\CategoryType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['type', 'name', 'slug', 'description', 'sort_order'];

    protected function casts(): array
    {
        return ['type' => CategoryType::class, 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            $base = Str::slug($category->slug ?: $category->name);
            $slug = $base;
            $i = 2;
            while (static::where('type', $category->type)->where('slug', $slug)
                ->when($category->exists, fn ($q) => $q->whereKeyNot($category->id))->exists()) {
                $slug = $base.'-'.$i++;
            }
            $category->slug = $slug;
        });
    }

    public function scopeOfType(Builder $query, CategoryType $type): Builder
    {
        return $query->where('type', $type->value)->orderBy('sort_order')->orderBy('name');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class);
    }

    public function usageCount(): int
    {
        return match ($this->type) {
            CategoryType::Project => $this->projects()->withTrashed()->count(),
            CategoryType::Service => $this->services()->withTrashed()->count(),
            CategoryType::Gallery => $this->galleryImages()->count(),
        };
    }
}
