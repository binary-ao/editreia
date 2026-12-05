<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    use ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->merge([
            'slug' => $this->filled('slug') ? Str::slug($this->input('slug')) : null,
            'is_featured' => $this->boolean('is_featured'),
            'status' => $this->input('action') === 'publish' ? PublishStatus::Published->value
                : ($this->input('action') === 'draft' ? PublishStatus::Draft->value : $this->input('status')),
        ]);
    }

    public function rules(): array
    {
        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('news_posts', 'slug')->ignore($this->route('news')?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:100000'],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título',
            'excerpt' => 'resumo',
            'body' => 'texto',
            'cover_id' => 'imagem de capa',
            'published_at' => 'data de publicação',
        ], $this->seoAttributes());
    }
}
