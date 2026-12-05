<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlockGroup;
use App\Enums\OrganizationType;
use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use App\Models\NewsPost;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Support\Seo;
use App\Support\Settings;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Settings $settings): View
    {
        $show = fn (string $section) => $settings->bool("home.show_$section");

        return view('site.home', [
            'seo' => Seo::make(null, $settings->get('seo.default_description'), $settings->media('home.hero_image')),
            'heroImage' => $settings->media('home.hero_image'),
            'aboutImage' => $settings->media('home.about_image'),
            'ctaImage' => $settings->media('home.cta_image'),
            'credentials' => ContentBlock::forGroup(BlockGroup::Credentials)->take(3),
            'mission' => Page::findPublished('missao'),
            'vision' => Page::findPublished('visao'),
            'stats' => $show('stats') ? ContentBlock::forGroup(BlockGroup::Stats) : collect(),
            'areas' => $show('areas') ? ContentBlock::forGroup(BlockGroup::Areas) : collect(),
            'services' => $show('services')
                ? Service::published()->where('is_featured', true)->ordered()->with('image')->take(6)->get()
                : collect(),
            'projects' => $show('projects')
                ? Project::published()->where('is_featured', true)->ordered()->with(['cover', 'category'])->take(6)->get()
                : collect(),
            'differentials' => $show('differentials') ? ContentBlock::forGroup(BlockGroup::Differentials) : collect(),
            'differentialsImage' => ContentBlock::published()->where('group', BlockGroup::Differentials->value)->whereNotNull('media_id')->ordered()->first()?->media,
            'process' => $show('process') ? ContentBlock::forGroup(BlockGroup::Process) : collect(),
            'organizations' => $show('clients')
                ? Organization::published()->where('is_featured', true)->ordered()->with('logo')->get()
                    ->sortBy(fn ($o) => $o->type === OrganizationType::Client ? 0 : 1)->values()
                : collect(),
            'news' => $show('news') ? $this->homeNews() : collect(),
            'showContact' => $show('contact'),
        ]);
    }

    /** Notícias destacadas; sem destaques, as 3 mais recentes. */
    private function homeNews()
    {
        $featured = NewsPost::published()->where('is_featured', true)->with('cover')->latestFirst()->take(3)->get();

        return $featured->isNotEmpty() ? $featured : NewsPost::published()->with('cover')->latestFirst()->take(3)->get();
    }
}
