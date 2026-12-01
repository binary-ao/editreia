<?php

namespace App\Http\Requests\Admin;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Upload (POST) e edição de metadados (PUT) da biblioteca de media.
 */
class MediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-content');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_placeholder' => $this->boolean('is_placeholder')]);
    }

    public function rules(): array
    {
        $rules = [
            'folder' => ['nullable', Rule::in(array_keys(Media::FOLDERS))],
            'title' => ['nullable', 'string', 'max:200'],
            'alt' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_placeholder' => ['boolean'],
        ];

        if ($this->isMethod('post')) {
            $rules['files'] = ['required', 'array', 'max:20'];
            $rules['files.*'] = MediaService::rules(true, true);
        }

        return $rules;
    }

    public function attributes(): array
    {
        return ['files' => 'ficheiros', 'files.*' => 'ficheiro', 'folder' => 'pasta', 'title' => 'título', 'alt' => 'texto alternativo', 'caption' => 'legenda'];
    }
}
