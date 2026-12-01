<?php

namespace App\Http\Requests\Admin;

use App\Enums\BlockGroup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    public function rules(): array
    {
        return [
            'group' => ['required', Rule::enum(BlockGroup::class)],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9\- ]+$/'],
            'value' => [Rule::requiredIf($this->input('group') === BlockGroup::Stats->value), 'nullable', 'string', 'max:40'],
            'media_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'group' => 'grupo', 'title' => 'título', 'subtitle' => 'subtítulo', 'body' => 'texto',
            'icon' => 'ícone', 'value' => 'valor', 'media_id' => 'imagem', 'notes' => 'nota interna',
        ];
    }

    public function messages(): array
    {
        return ['icon.regex' => 'O ícone deve ser uma classe Font Awesome (ex.: fas fa-building).'];
    }
}
