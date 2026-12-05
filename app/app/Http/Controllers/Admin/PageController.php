<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ActivityLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Onde cada página do sistema aparece no site (ajuda para o editor). */
    public const USAGE = [
        'empresa' => 'Página "A Empresa" (secção "Quem somos")',
        'historia' => 'Secção "Percurso" da página "A Empresa" (só aparece com conteúdo)',
        'missao' => 'Missão: homepage e página "A Empresa" (usa o campo Resumo)',
        'visao' => 'Visão: homepage e página "A Empresa" (usa o campo Resumo)',
        'capacidade-tecnica' => 'Secção "Capacidade técnica" da página "A Empresa"',
        'servicos' => 'Cabeçalho e SEO da página "Serviços"',
        'projectos' => 'Cabeçalho e SEO da página "Projectos"',
        'noticias' => 'Cabeçalho e SEO da página "Notícias"',
        'galeria' => 'Cabeçalho e SEO da página "Galeria"',
        'clientes-e-parceiros' => 'Cabeçalho e introdução da página "Clientes e Parceiros"',
        'contactos' => 'Cabeçalho e introdução da página "Contactos"',
        'politica-de-privacidade' => 'Política de privacidade (rodapé e formulário de contacto)',
    ];

    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::with('editor')->orderByDesc('is_system')->orderBy('title')->get(),
            'usage' => self::USAGE,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => false, 'robots_index' => true]), 'usage' => null]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $page = new Page;
        $this->fillAndSave($page, $request);
        ActivityLogger::log('created', "Criou a página «{$page->title}»", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página criada.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page->load(['image', 'ogImage']), 'usage' => self::USAGE[$page->slug] ?? null]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->fillAndSave($page, $request);
        ActivityLogger::log('updated', "Editou a página «{$page->title}»", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página guardada.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_system) {
            return back()->with('error', 'Esta página é utilizada pelo website e não pode ser eliminada. Pode ocultá-la desmarcando "Publicada".');
        }
        $page->delete();
        ActivityLogger::log('deleted', "Eliminou a página «{$page->title}»", $page);

        return redirect()->route('admin.pages.index')->with('success', 'Página eliminada.');
    }

    private function fillAndSave(Page $page, PageRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);
        $page->fill($data);
        $page->updated_by = $request->user()->id;
        $page->save();
    }
}
