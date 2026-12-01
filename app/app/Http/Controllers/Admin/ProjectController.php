<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado', 'categoria']);

        $projects = Project::query()
            ->when(($filters['estado'] ?? null) === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($filters['estado'] ?? null, ['draft', 'published'], true), fn ($q) => $q->where('status', $filters['estado']))
            ->when(($filters['estado'] ?? null) === 'destaque', fn ($q) => $q->where('is_featured', true))
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('location', 'like', '%'.addcslashes($term, '%_').'%')))
            ->with(['cover', 'category'])
            ->withCount('images')
            ->orderBy('sort_order')->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'filters' => $filters,
            'categories' => Category::ofType(CategoryType::Project)->get(),
            'trashCount' => Project::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', $this->formData(new Project(['status' => PublishStatus::Draft, 'robots_index' => true])));
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = new Project;
        $this->fillAndSave($project, $request);
        ActivityLogger::log('created', "Criou o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Projecto criado. Pode agora adicionar imagens à galeria do projecto.');
    }

    public function edit(Project $project): View
    {
        $project->load(['images.media', 'cover', 'ogImage', 'services']);

        return view('admin.projects.form', $this->formData($project));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $wasPublished = $project->isPublished();
        $this->fillAndSave($project, $request);

        $action = ! $wasPublished && $project->isPublished() ? 'published' : ($wasPublished && ! $project->isPublished() ? 'unpublished' : 'updated');
        ActivityLogger::log($action, match ($action) {
            'published' => "Publicou o projecto «{$project->title}»",
            'unpublished' => "Passou a rascunho o projecto «{$project->title}»",
            default => "Editou o projecto «{$project->title}»",
        }, $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Projecto guardado.');
    }

    /** Acções rápidas: publicar, despublicar, destacar. */
    public function toggle(Request $request, Project $project): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];

        match ($action) {
            'publish' => $project->status = PublishStatus::Published,
            'unpublish' => $project->status = PublishStatus::Draft,
            'feature' => $project->is_featured = true,
            'unfeature' => $project->is_featured = false,
        };
        $project->updated_by = $request->user()->id;
        $project->save();

        $labels = ['publish' => 'publicado', 'unpublish' => 'passado a rascunho', 'feature' => 'destacado', 'unfeature' => 'retirado dos destaques'];
        ActivityLogger::log(in_array($action, ['publish', 'unpublish']) ? $action.'ed' : 'updated', "Projecto «{$project->title}» {$labels[$action]}", $project);

        return back()->with('success', "Projecto {$labels[$action]}.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete(); // soft delete: pode ser restaurado
        ActivityLogger::log('deleted', "Enviou para o lixo o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.index')->with('success', 'Projecto enviado para o lixo. Pode restaurá-lo no separador "Lixo".');
    }

    public function restore(int $id): RedirectResponse
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();
        ActivityLogger::log('updated', "Restaurou o projecto «{$project->title}»", $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Projecto restaurado (estado mantido).');
    }

    private function fillAndSave(Project $project, ProjectRequest $request): void
    {
        $data = $request->validated();
        $data['description'] = $this->html->clean($data['description'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $project->fill(Arr::except($data, ['service_ids']));
        $project->updated_by = $request->user()->id;
        $project->created_by ??= $request->user()->id;
        $project->save();

        $project->services()->sync($data['service_ids'] ?? []);
    }

    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'categories' => Category::ofType(CategoryType::Project)->get(),
            'services' => Service::orderBy('sort_order')->get(['id', 'title', 'status']),
            'galleryCategories' => Category::ofType(CategoryType::Gallery)->get(),
        ];
    }
}
