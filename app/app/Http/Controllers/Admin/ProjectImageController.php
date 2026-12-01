<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryImageRequest;
use App\Models\GalleryImage;
use App\Models\Media;
use App\Models\Project;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Galeria de imagens de um projecto (tabela gallery_images com project_id).
 */
class ProjectImageController extends Controller
{
    use SortsRecords;

    public function store(GalleryImageRequest $request, Project $project, MediaService $media): RedirectResponse
    {
        $data = $request->validated();
        $next = (int) $project->images()->max('sort_order') + 1;
        $count = 0;

        foreach ($request->file('files', []) as $file) {
            try {
                $item = $media->store($file, [
                    'folder' => 'projectos',
                    'title' => $project->title,
                    'alt' => $data['alt'] ?? $project->title,
                    'is_placeholder' => $data['is_placeholder'] ?? false,
                ]);
            } catch (RuntimeException $e) {
                return back()->withErrors(['files' => $e->getMessage().($count ? " ({$count} imagem(ns) anterior(es) foram adicionadas.)" : '')]);
            }
            $this->attach($project, $item, $data, $next++);
            $count++;
        }

        foreach ($data['media_ids'] ?? [] as $mediaId) {
            $this->attach($project, Media::findOrFail($mediaId), $data, $next++);
            $count++;
        }

        // Primeira imagem passa a capa se o projecto ainda não tiver.
        if (! $project->cover_id && $first = $project->images()->first()) {
            $project->update(['cover_id' => $first->media_id]);
        }

        ActivityLogger::log('uploaded', "Adicionou {$count} imagem(ns) ao projecto «{$project->title}»", $project);

        return redirect()->to(route('admin.projects.edit', $project).'#galeria')->with('success', "{$count} imagem(ns) adicionada(s) ao projecto.");
    }

    public function update(Request $request, Project $project, GalleryImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:200'],
            'alt' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
            'show_in_gallery' => ['boolean'],
        ]);

        $image->update([
            'title' => $data['title'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'show_in_gallery' => $request->boolean('show_in_gallery'),
        ]);
        if (array_key_exists('alt', $data)) {
            $image->media->update(['alt' => $data['alt']]);
        }

        return redirect()->to(route('admin.projects.edit', $project).'#galeria')->with('success', 'Imagem actualizada.');
    }

    public function sort(Request $request, Project $project): JsonResponse
    {
        return $this->applySort($request, GalleryImage::where('project_id', $project->id));
    }

    public function cover(Project $project, GalleryImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);
        $project->update(['cover_id' => $image->media_id]);

        return redirect()->to(route('admin.projects.edit', $project).'#galeria')->with('success', 'Imagem de capa actualizada.');
    }

    /** Remove a imagem do projecto. O ficheiro continua na biblioteca de media. */
    public function destroy(Project $project, GalleryImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        if ($project->cover_id === $image->media_id) {
            $project->update(['cover_id' => null]);
        }
        $image->delete();
        ActivityLogger::log('deleted', "Removeu uma imagem do projecto «{$project->title}»", $project);

        return redirect()->to(route('admin.projects.edit', $project).'#galeria')
            ->with('success', 'Imagem removida do projecto. O ficheiro continua disponível na biblioteca de media.');
    }

    private function attach(Project $project, Media $media, array $data, int $order): void
    {
        GalleryImage::create([
            'media_id' => $media->id,
            'project_id' => $project->id,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'] ?? null,
            'sort_order' => $order,
            'is_published' => true,
            'show_in_gallery' => $data['show_in_gallery'] ?? true,
        ]);
    }
}
