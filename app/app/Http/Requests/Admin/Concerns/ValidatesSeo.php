<?php

namespace App\Http\Requests\Admin\Concerns;

/**
 * Regras e normalização dos campos SEO partilhados.
 */
trait ValidatesSeo
{
    protected function seoRules(): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'og_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'robots_index' => ['boolean'],
            'canonical_url' => ['nullable', 'url:https,http', 'max:255'],
        ];
    }

    protected function seoAttributes(): array
    {
        return [
            'meta_title' => 'meta title',
            'meta_description' => 'meta description',
            'og_image_id' => 'imagem Open Graph',
            'canonical_url' => 'URL canónico',
        ];
    }

    protected function prepareSeo(): void
    {
        $this->merge(['robots_index' => $this->boolean('robots_index')]);
    }
}
