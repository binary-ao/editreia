<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $page = Page::findPublished('servicos');

        return view('site.services.index', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Serviços'),
            'services' => Service::published()->ordered()->with('image')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::published()->with(['image', 'ogImage'])->where('slug', $slug)->firstOrFail();

        return view('site.services.show', [
            'service' => $service,
            'seo' => Seo::forModel($service),
            'others' => Service::published()->ordered()->get(['id', 'title', 'slug']),
            'projects' => Project::published()
                ->whereHas('services', fn ($q) => $q->whereKey($service->id))
                ->ordered()->with(['cover', 'category'])->take(3)->get(),
        ]);
    }
}
