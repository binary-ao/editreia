<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = NewsPost::published()->with('cover')->latestFirst()->paginate(9);

        $page = Page::findPublished('noticias');
        $seo = $page ? Seo::forModel($page, 'website') : Seo::make('Notícias');
        if ($news->currentPage() > 1) {
            $seo->canonical = route('news.index');
        }

        return view('site.news.index', compact('page', 'seo', 'news'));
    }

    public function show(string $slug): View
    {
        $post = NewsPost::published()->with(['cover', 'ogImage'])->where('slug', $slug)->firstOrFail();

        return view('site.news.show', [
            'post' => $post,
            'seo' => Seo::forModel($post),
            'related' => NewsPost::published()->whereKeyNot($post->id)->with('cover')->latestFirst()->take(3)->get(),
        ]);
    }
}
