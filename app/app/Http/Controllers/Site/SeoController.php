<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('company'), 'priority' => '0.8'],
            ['loc' => route('services.index'), 'priority' => '0.9'],
            ['loc' => route('projects.index'), 'priority' => '0.9'],
            ['loc' => route('clients'), 'priority' => '0.6'],
            ['loc' => route('news.index'), 'priority' => '0.7'],
            ['loc' => route('gallery'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.7'],
        ]);

        Service::published()->where('robots_index', true)->ordered()->get(['slug', 'updated_at'])
            ->each(fn ($s) => $urls->push(['loc' => route('services.show', $s->slug), 'lastmod' => $s->updated_at, 'priority' => '0.8']));

        Project::published()->where('robots_index', true)->ordered()->get(['slug', 'updated_at'])
            ->each(fn ($p) => $urls->push(['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.8']));

        NewsPost::published()->where('robots_index', true)->latestFirst()->get(['slug', 'updated_at'])
            ->each(fn ($n) => $urls->push(['loc' => route('news.show', $n->slug), 'lastmod' => $n->updated_at, 'priority' => '0.6']));

        Page::published()->where('robots_index', true)->where('is_system', false)->get(['slug', 'updated_at'])
            ->each(fn ($p) => $urls->push(['loc' => route('pages.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.3']));

        return response()
            ->view('site.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $allow = (bool) (int) setting('seo.robots_index', '1');

        $lines = $allow
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /*?q=', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
