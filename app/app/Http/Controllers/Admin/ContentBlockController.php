<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BlockGroup;
use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContentBlockRequest;
use App\Models\ContentBlock;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Blocos institucionais: áreas de actuação, valores, diferenciais, processo, credenciais e indicadores.
 */
class ContentBlockController extends Controller
{
    use SortsRecords;

    public const HELP = [
        'areas' => 'Mostradas na homepage e na página "A Empresa".',
        'values' => 'Mostrados na página "A Empresa".',
        'differentials' => 'Homepage e página "A Empresa". A imagem do primeiro diferencial com imagem é usada na homepage.',
        'process' => 'Passos "Como trabalhamos" na homepage.',
        'credentials' => 'Alvarás e certificações. Os 3 primeiros publicados aparecem por baixo do hero da homepage. Publique apenas credenciais válidas.',
        'stats' => 'Indicadores numéricos da homepage. Publique apenas números confirmados (ex.: obras concluídas).',
    ];

    public function index(Request $request): View
    {
        $group = BlockGroup::tryFrom((string) $request->query('grupo')) ?? BlockGroup::Areas;

        return view('admin.blocks.index', [
            'group' => $group,
            'blocks' => ContentBlock::where('group', $group->value)->ordered()->with('media')->get(),
            'counts' => ContentBlock::selectRaw('`group`, count(*) as total')->groupBy('group')->pluck('total', 'group'),
            'help' => self::HELP[$group->value],
        ]);
    }

    public function create(Request $request): View
    {
        $group = BlockGroup::tryFrom((string) $request->query('grupo')) ?? BlockGroup::Areas;

        return view('admin.blocks.form', ['block' => new ContentBlock(['group' => $group, 'is_published' => true])]);
    }

    public function store(ContentBlockRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= ContentBlock::where('group', $data['group'])->max('sort_order') + 1;
        $block = ContentBlock::create($data);
        ActivityLogger::log('created', "Criou o bloco «{$block->title}» ({$block->group->label()})", $block);

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Bloco criado.');
    }

    public function edit(ContentBlock $block): View
    {
        return view('admin.blocks.form', ['block' => $block->load('media')]);
    }

    public function update(ContentBlockRequest $request, ContentBlock $block): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $block->sort_order;
        $block->update($data);
        ActivityLogger::log('updated', "Editou o bloco «{$block->title}» ({$block->group->label()})", $block);

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Bloco guardado.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, ContentBlock::query());
    }

    public function destroy(ContentBlock $block): RedirectResponse
    {
        $block->delete();
        ActivityLogger::log('deleted', "Eliminou o bloco «{$block->title}»", $block);

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Bloco eliminado.');
    }
}
