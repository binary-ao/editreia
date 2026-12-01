<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => $this->filled('slug') ? Str::slug($this->input('slug')) : null]);
        if ($category = $this->route('category')) {
            $this->merge(['type' => $category->type->value]); // o tipo não muda depois de criado
        }
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(CategoryType::class)],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120',
                Rule::unique('categories', 'slug')->where('type', $this->input('type'))->ignore($this->route('category')?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function attributes(): array
    {
        return ['type' => 'tipo', 'name' => 'nome', 'description' => 'descrição', 'sort_order' => 'ordem'];
    }
}
