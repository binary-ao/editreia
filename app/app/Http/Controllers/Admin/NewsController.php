<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\NewsPost;
use App\Services\ActivityLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $status = $request->query('estado');
        $term = trim((string) $request->query('q'));

        $news = NewsPost::query()
            ->when($status === 'lixo', fn ($q) => $q->onlyTrashed())
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->when($term !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($term, '%_').'%'))
            ->with('cover')
            ->orderByRaw('published_at is null desc')
            ->latestFirst()
            ->paginate(15)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'status' => $status,
            'term' => $term,
            'trashCount' => NewsPost::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['post' => new NewsPost(['status' => PublishStatus::Draft, 'robots_index' => true])]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $post = new NewsPost;
        $this->fillAndSave($post, $request);
        ActivityLogger::log('created', "Criou a notícia «{$post->title}»", $post);

        return redirect()->route('admin.news.edit', $post)->with('success', 'Notícia guardada.');
    }

    public function edit(NewsPost $news): View
    {
        return view('admin.news.form', ['post' => $news->load(['cover', 'ogImage'])]);
    }

    public function update(NewsRequest $request, NewsPost $news): RedirectResponse
    {
        $wasPublished = $news->isPublished();
        $this->fillAndSave($news, $request);

        $action = ! $wasPublished && $news->isPublished() ? 'published' : ($wasPublished && ! $news->isPublished() ? 'unpublished' : 'updated');
        ActivityLogger::log($action, match ($action) {
            'published' => "Publicou a notícia «{$news->title}»",
            'unpublished' => "Passou a rascunho a notícia «{$news->title}»",
            default => "Editou a notícia «{$news->title}»",
        }, $news);

        return redirect()->route('admin.news.edit', $news)->with('success', 'Notícia guardada.');
    }

    public function toggle(Request $request, NewsPost $news): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];

        match ($action) {
            'publish' => $news->status = PublishStatus::Published,
            'unpublish' => $news->status = PublishStatus::Draft,
            'feature' => $news->is_featured = true,
            'unfeature' => $news->is_featured = false,
        };
        $news->updated_by = $request->user()->id;
        $news->save();

        $labels = ['publish' => 'publicada', 'unpublish' => 'passada a rascunho', 'feature' => 'destacada na homepage', 'unfeature' => 'retirada da homepage'];
        ActivityLogger::log('updated', "Notícia «{$news->title}» {$labels[$action]}", $news);

        return back()->with('success', "Notícia {$labels[$action]}.");
    }

    public function destroy(NewsPost $news): RedirectResponse
    {
        $news->delete();
        ActivityLogger::log('deleted', "Enviou para o lixo a notícia «{$news->title}»", $news);

        return redirect()->route('admin.news.index')->with('success', 'Notícia enviada para o lixo. Pode restaurá-la no separador «Lixo».');
    }

    public function restore(int $id): RedirectResponse
    {
        $post = NewsPost::onlyTrashed()->findOrFail($id);
        $post->restore();
        ActivityLogger::log('updated', "Restaurou a notícia «{$post->title}»", $post);

        return redirect()->route('admin.news.edit', $post)->with('success', 'Notícia restaurada.');
    }

    private function fillAndSave(NewsPost $post, NewsRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);

        $post->fill($data);
        $post->updated_by = $request->user()->id;
        $post->created_by ??= $request->user()->id;
        $post->save();
    }
}
