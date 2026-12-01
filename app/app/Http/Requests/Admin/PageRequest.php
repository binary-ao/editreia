<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    use ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $page = $this->route('page');
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            // O slug das páginas do sistema é fixo (o site depende dele).
            'slug' => $page?->is_system ? $page->slug : Str::slug((string) ($this->input('slug') ?: $this->input('title'))),
        ]);
    }

    public function rules(): array
    {
        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:190', Rule::unique('pages', 'slug')->ignore($this->route('page')?->id)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:100000'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_published' => ['boolean'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título', 'subtitle' => 'subtítulo', 'excerpt' => 'resumo', 'body' => 'conteúdo', 'image_id' => 'imagem',
        ], $this->seoAttributes());
    }
}
