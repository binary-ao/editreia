<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Chaves de configuração cujo valor é o id de um ficheiro da biblioteca de media. */
    public static function mediaKeys(): array
    {
        return collect(config('site.settings'))
            ->flatMap(fn ($section) => $section['fields'])
            ->filter(fn ($field) => ($field['type'] ?? 'text') === 'media')
            ->keys()
            ->all();
    }
}
