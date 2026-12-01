<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategoryType;
use App\Enums\ProjectStatus;
use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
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
            'show_client' => $this->boolean('show_client'),
            'is_featured' => $this->boolean('is_featured'),
            'is_illustrative' => $this->boolean('is_illustrative'),
            // O botão clicado define o estado: "Guardar rascunho" ou "Publicar".
            'status' => $this->input('action') === 'publish' ? PublishStatus::Published->value
                : ($this->input('action') === 'draft' ? PublishStatus::Draft->value : $this->input('status')),
        ]);
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('type', CategoryType::Project->value)],
            'client_name' => ['nullable', 'string', 'max:200'],
            'show_client' => ['boolean'],
            'location' => ['nullable', 'string', 'max:200'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:'.(date('Y') + 5)],
            'period_label' => ['nullable', 'string', 'max:100'],
            'project_status' => ['nullable', Rule::enum(ProjectStatus::class)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:60000'],
            'challenge' => ['nullable', 'string', 'max:5000'],
            'solution' => ['nullable', 'string', 'max:5000'],
            'scope' => ['nullable', 'string', 'max:5000'],
            'technical_info' => ['nullable', 'string', 'max:5000'],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_featured' => ['boolean'],
            'is_illustrative' => ['boolean'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'nome do projecto',
            'category_id' => 'categoria',
            'client_name' => 'cliente',
            'location' => 'localização',
            'year' => 'ano',
            'period_label' => 'período',
            'project_status' => 'estado da obra',
            'excerpt' => 'resumo',
            'description' => 'descrição',
            'challenge' => 'desafio',
            'solution' => 'solução executada',
            'scope' => 'trabalhos executados',
            'technical_info' => 'informações técnicas',
            'cover_id' => 'imagem de capa',
            'published_at' => 'data de publicação',
            'sort_order' => 'ordem',
            'service_ids' => 'serviços envolvidos',
        ], $this->seoAttributes());
    }
}
