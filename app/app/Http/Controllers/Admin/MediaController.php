<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MediaRequest;
use App\Models\Media;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;
use RuntimeException;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $service) {}

    public function index(Request $request): View
    {
        return view('admin.media.index', [
            'items' => $this->query($request)->paginate(36)->withQueryString(),
            'filters' => $request->only(['q', 'pasta', 'estado']),
            'folders' => Media::FOLDERS,
            'placeholderCount' => Media::where('is_placeholder', true)->count(),
        ]);
    }

    /** Selector usado nos formulários (HTML parcial carregado no modal). */
    public function picker(Request $request): View
    {
        return view('admin.media.picker', [
            'items' => $this->query($request)->images()->paginate(24)->withQueryString(),
            'filters' => $request->only(['q', 'pasta']),
            'folders' => Media::FOLDERS,
        ]);
    }

    public function store(MediaRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $created = [];

        try {
            foreach ($request->file('files') as $file) {
                $created[] = $this->service->store($file, [
                    'folder' => $data['folder'] ?? 'geral',
                    'title' => $data['title'] ?? null,
                    'alt' => $data['alt'] ?? null,
                    'is_placeholder' => $data['is_placeholder'],
                ]);
            }
        } catch (RuntimeException $e) {
            return $request->expectsJson()
                ? response()->json(['message' => $e->getMessage()], 422)
                : back()->with('error', $e->getMessage());
        }

        ActivityLogger::log('uploaded', 'Carregou '.count($created).' ficheiro(s) para a biblioteca de media');

        if ($request->expectsJson()) {
            return response()->json(['items' => collect($created)->map(fn (Media $m) => $this->toJson($m))]);
        }

        return back()->with('success', count($created).' ficheiro(s) carregado(s).');
    }

    public function edit(Media $media): View
    {
        return view('admin.media.edit', ['media' => $media, 'usages' => $this->describeUsages($media), 'folders' => Media::FOLDERS]);
    }

    public function update(MediaRequest $request, Media $media): RedirectResponse
    {
        $media->update(Arr::only($request->validated(), ['folder', 'title', 'alt', 'caption', 'is_placeholder']));
        ActivityLogger::log('updated', "Editou os dados do ficheiro «{$media->title}»", $media);

        return redirect()->route('admin.media.edit', $media)->with('success', 'Dados do ficheiro guardados.');
    }

    /** Substitui o ficheiro mantendo todas as utilizações (ex.: trocar uma imagem ilustrativa por uma fotografia real). */
    public function replace(Request $request, Media $media): RedirectResponse
    {
        $request->validate(['file' => MediaService::rules(true, true)], [], ['file' => 'ficheiro']);

        try {
            $this->service->replace($media, $request->file('file'));
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        ActivityLogger::log('uploaded', "Substituiu o ficheiro «{$media->title}»", $media);

        return redirect()->route('admin.media.edit', $media)->with('success', 'Ficheiro substituído. Todas as páginas que o utilizam já mostram a nova imagem.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        try {
            $this->service->delete($media);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
        ActivityLogger::log('deleted', "Eliminou o ficheiro «{$media->title}»");

        return redirect()->route('admin.media.index')->with('success', 'Ficheiro eliminado.');
    }

    private function query(Request $request)
    {
        return Media::query()
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('original_name', 'like', '%'.addcslashes($term, '%_').'%')
                ->orWhere('alt', 'like', '%'.addcslashes($term, '%_').'%')))
            ->when(array_key_exists((string) $request->query('pasta'), Media::FOLDERS), fn ($q) => $q->where('folder', $request->query('pasta')))
            ->when($request->query('estado') === 'ilustrativa', fn ($q) => $q->where('is_placeholder', true))
            ->latest('id');
    }

    private function toJson(Media $m): array
    {
        return [
            'id' => $m->id,
            'title' => $m->title,
            'alt' => $m->alt,
            'thumb' => $m->url('thumb'),
            'url' => $m->url(),
            'is_placeholder' => $m->is_placeholder,
        ];
    }

    /** Utilizações legíveis para o editor. */
    private function describeUsages(Media $media): array
    {
        $labels = [
            'services' => ['Serviço', fn ($id) => route('admin.services.edit', $id)],
            'projects' => ['Projecto', fn ($id) => route('admin.projects.edit', $id)],
            'gallery_images' => ['Imagem da galeria', fn ($id) => route('admin.gallery.edit', $id)],
            'organizations' => ['Cliente/parceiro', fn ($id) => route('admin.organizations.edit', $id)],
            'pages' => ['Página', fn ($id) => route('admin.pages.edit', $id)],
            'content_blocks' => ['Bloco institucional', fn ($id) => route('admin.blocks.edit', $id)],
        ];

        return collect($media->usages())->map(function ($u) use ($labels) {
            if ($u['table'] === 'settings') {
                $label = collect(config('site.settings'))->flatMap(fn ($s) => $s['fields'])->get($u['column'])['label'] ?? $u['column'];

                return ['label' => 'Configuração: '.$label, 'url' => str_starts_with($u['column'], 'home.') ? route('admin.homepage.edit') : null];
            }
            [$label, $url] = $labels[$u['table']];

            return ['label' => "$label #{$u['id']}".($u['column'] === 'og_image_id' ? ' (imagem SEO)' : ''), 'url' => $url($u['id'])];
        })->all();
    }
}
