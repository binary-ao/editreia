<?php

namespace App\Http\Controllers\Site;

use App\Enums\CategoryType;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Imagens públicas: publicadas, visíveis na galeria e, se associadas a um projecto, só de projectos publicados.
        $visible = fn (Builder $q) => $q->published()
            ->where('show_in_gallery', true)
            ->where(fn ($w) => $w->whereNull('project_id')->orWhereHas('project', fn ($p) => $p->published()));

        $categories = Category::ofType(CategoryType::Gallery)
            ->withCount(['galleryImages' => $visible])
            ->get()
            ->filter(fn ($c) => $c->gallery_images_count > 0);

        $active = $categories->firstWhere('slug', (string) $request->query('categoria'));

        $images = GalleryImage::query()
            ->tap($visible)
            ->when($active, fn ($q) => $q->where('category_id', $active->id))
            ->with(['media', 'project', 'category'])
            ->ordered()
            ->paginate(24)
            ->withQueryString();

        $page = Page::findPublished('galeria');
        $seo = $page ? Seo::forModel($page, 'website') : Seo::make('Galeria');
        if ($active || $images->currentPage() > 1) {
            $seo->canonical = route('gallery');
        }

        return view('site.gallery', compact('page', 'seo', 'images', 'categories', 'active'));
    }
}
