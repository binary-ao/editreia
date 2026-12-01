<?php

namespace App\Http\Controllers\Site;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Project;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = Str::limit((string) $request->query('categoria'), 100, '');
        $search = Str::limit(trim((string) $request->query('q')), 80, '');

        $categories = Category::ofType(CategoryType::Project)
            ->withCount(['projects' => fn ($q) => $q->published()])
            ->get()
            ->filter(fn ($c) => $c->projects_count > 0);

        $active = $categorySlug ? $categories->firstWhere('slug', $categorySlug) : null;

        $projects = Project::published()
            ->with(['cover', 'category'])
            ->when($active, fn ($q) => $q->where('category_id', $active->id))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('excerpt', 'like', $term));
            })
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        $page = Page::findPublished('projectos');
        $seo = $page ? Seo::forModel($page, 'website') : Seo::make('Projectos');
        // Páginas filtradas não devem competir com a listagem principal.
        if ($active || $search !== '' || $projects->currentPage() > 1) {
            $seo->canonical = route('projects.index');
        }

        return view('site.projects.index', compact('page', 'seo', 'projects', 'categories', 'active', 'search'));
    }

    public function show(string $slug): View
    {
        $project = Project::published()
            ->with(['cover', 'category', 'services' => fn ($q) => $q->published(), 'images' => fn ($q) => $q->published()->with('media')])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Project::published()
            ->whereKeyNot($project->id)
            ->when($project->category_id, fn ($q) => $q->orderByRaw('category_id = ? desc', [$project->category_id]))
            ->ordered()
            ->with(['cover', 'category'])
            ->take(3)
            ->get();

        return view('site.projects.show', [
            'project' => $project,
            'seo' => Seo::forModel($project),
            'related' => $related,
        ]);
    }
}
