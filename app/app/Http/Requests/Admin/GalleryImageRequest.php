<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use App\Services\MediaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Criação (upload múltiplo) e edição de imagens da galeria.
 */
class GalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published', true),
            'show_in_gallery' => $this->boolean('show_in_gallery', true),
            'is_placeholder' => $this->boolean('is_placeholder'),
        ]);
    }

    public function rules(): array
    {
        $creating = $this->isMethod('post');

        return [
            'files' => [$creating ? 'required_without:media_ids' : 'prohibited', 'array', 'max:20'],
            'files.*' => MediaService::rules(true, false),
            'media_ids' => ['nullable', 'array', 'max:50'],
            'media_ids.*' => ['integer', 'exists:media,id'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('type', CategoryType::Gallery->value)],
            'title' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['boolean'],
            'show_in_gallery' => ['boolean'],
            'is_placeholder' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'files' => 'imagens', 'files.*' => 'imagem', 'media_ids' => 'imagens da biblioteca', 'project_id' => 'projecto',
            'category_id' => 'categoria', 'title' => 'título', 'description' => 'descrição', 'alt' => 'texto alternativo',
        ];
    }
}
