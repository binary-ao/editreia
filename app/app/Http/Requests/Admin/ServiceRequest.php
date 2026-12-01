<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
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
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('services', 'slug')->ignore($this->route('service')?->id)],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('type', CategoryType::Service->value)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:60000'],
            'highlights' => ['nullable', 'string', 'max:5000'],
            'icon' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9\- ]+$/'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'is_featured' => ['boolean'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título',
            'category_id' => 'categoria',
            'excerpt' => 'descrição curta',
            'body' => 'descrição detalhada',
            'highlights' => 'pontos-chave',
            'icon' => 'ícone',
            'image_id' => 'imagem',
            'sort_order' => 'ordem',
        ], $this->seoAttributes());
    }

    public function messages(): array
    {
        return ['icon.regex' => 'O ícone deve ser uma classe Font Awesome (ex.: fas fa-building).'];
    }
}
