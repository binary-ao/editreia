<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImageRequest;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\Project;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class GalleryController extends Controller
{
    use SortsRecords;

    public function index(Request $request): View
    {
        $filters = $request->only(['categoria', 'projecto', 'estado']);

        $images = GalleryImage::query()
            ->when($filters['categoria'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->when(($filters['projecto'] ?? null) === 'nenhum', fn ($q) => $q->whereNull('project_id'))
            ->when(is_numeric($filters['projecto'] ?? null), fn ($q) => $q->where('project_id', $filters['projecto']))
            ->when(($filters['estado'] ?? null) === 'oculta', fn ($q) => $q->where(fn ($w) => $w->where('is_published', false)->orWhere('show_in_gallery', false)))
            ->when(($filters['estado'] ?? null) === 'ilustrativa', fn ($q) => $q->whereHas('media', fn ($m) => $m->where('is_placeholder', true)))
            ->with(['media', 'project', 'category'])
            ->ordered()
            ->paginate(36)
            ->withQueryString();

        return view('admin.gallery.index', [
            'images' => $images,
            'filters' => $filters,
            'categories' => Category::ofType(CategoryType::Gallery)->get(),
            'projects' => Project::orderBy('title')->get(['id', 'title']),
            // A ordenação por arrastar só faz sentido com a lista completa, sem filtros.
            'sortable' => empty(array_filter($filters)) && $images->lastPage() === 1,
        ]);
    }

    public function store(GalleryImageRequest $request, MediaService $media): RedirectResponse
    {
        $data = $request->validated();
        $next = (int) GalleryImage::max('sort_order') + 1;
        $count = 0;

        foreach ($request->file('files', []) as $file) {
            try {
                $item = $media->store($file, [
                    'folder' => 'galeria',
                    'title' => $data['title'] ?? null,
                    'alt' => $data['alt'] ?? null,
                    'is_placeholder' => $data['is_placeholder'] ?? false,
                ]);
            } catch (RuntimeException $e) {
                return back()->withErrors(['files' => $e->getMessage()]);
            }
            $this->create($item, $data, $next++);
            $count++;
        }
        foreach ($data['media_ids'] ?? [] as $id) {
            $this->create(Media::findOrFail($id), $data, $next++);
            $count++;
        }

        ActivityLogger::log('uploaded', "Adicionou {$count} imagem(ns) à galeria");

        return redirect()->route('admin.gallery.index')->with('success', "{$count} imagem(ns) adicionada(s) à galeria.");
    }

    public function edit(GalleryImage $image): View
    {
        return view('admin.gallery.edit', [
            'image' => $image->load('media'),
            'categories' => Category::ofType(CategoryType::Gallery)->get(),
            'projects' => Project::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(GalleryImageRequest $request, GalleryImage $image): RedirectResponse
    {
        $data = $request->validated();
        $image->update([
            'project_id' => $data['project_id'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? $image->sort_order,
            'is_published' => $data['is_published'],
            'show_in_gallery' => $data['show_in_gallery'],
        ]);
        $image->media->update(['alt' => $data['alt'] ?? $image->media->alt, 'is_placeholder' => $data['is_placeholder']]);
        ActivityLogger::log('updated', 'Editou a imagem «'.$image->label().'» da galeria', $image);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagem actualizada.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, GalleryImage::query());
    }

    /** Remove a imagem da galeria; o ficheiro mantém-se na biblioteca de media. */
    public function destroy(GalleryImage $image): RedirectResponse
    {
        $label = $image->label();
        if ($image->project && $image->project->cover_id === $image->media_id) {
            $image->project->update(['cover_id' => null]);
        }
        $image->delete();
        ActivityLogger::log('deleted', "Removeu a imagem «{$label}» da galeria");

        return back()->with('success', 'Imagem removida da galeria. O ficheiro continua na biblioteca de media.');
    }

    private function create(Media $media, array $data, int $order): void
    {
        GalleryImage::create([
            'media_id' => $media->id,
            'project_id' => $data['project_id'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'sort_order' => $order,
            'is_published' => $data['is_published'] ?? true,
            'show_in_gallery' => $data['show_in_gallery'] ?? true,
        ]);
    }
}
