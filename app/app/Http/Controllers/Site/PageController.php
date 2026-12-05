<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlockGroup;
use App\Enums\OrganizationType;
use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use App\Models\Organization;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Página "A Empresa". */
    public function company(): View
    {
        $page = Page::findPublished('empresa');
        abort_if(! $page, 404);

        return view('site.company', [
            'page' => $page,
            'seo' => Seo::forModel($page, 'website'),
            'history' => Page::findPublished('historia'),
            'mission' => Page::findPublished('missao'),
            'vision' => Page::findPublished('visao'),
            'capacity' => Page::findPublished('capacidade-tecnica'),
            'values' => ContentBlock::forGroup(BlockGroup::Values),
            'areas' => ContentBlock::forGroup(BlockGroup::Areas),
            'differentials' => ContentBlock::forGroup(BlockGroup::Differentials),
            'credentials' => ContentBlock::forGroup(BlockGroup::Credentials),
        ]);
    }

    /** Página "Clientes e Parceiros". */
    public function clients(): View
    {
        $page = Page::findPublished('clientes-e-parceiros');
        $orgs = Organization::published()->ordered()->with('logo')->get();

        return view('site.clients', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Clientes e Parceiros'),
            'clients' => $orgs->where('type', OrganizationType::Client)->values(),
            'partners' => $orgs->where('type', OrganizationType::Partner)->values(),
        ]);
    }

    /** Páginas institucionais adicionais (ex.: política de privacidade). */
    public function show(string $slug): View
    {
        // Páginas usadas como secções de outras páginas não têm URL próprio.
        abort_if(in_array($slug, ['empresa', 'historia', 'missao', 'visao', 'capacidade-tecnica', 'clientes-e-parceiros', 'noticias'], true), 404);

        $page = Page::findPublished($slug);
        abort_if(! $page, 404);

        return view('site.page', ['page' => $page, 'seo' => Seo::forModel($page, 'website')]);
    }
}
