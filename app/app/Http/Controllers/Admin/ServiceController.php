<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CategoryType;
use App\Enums\PublishStatus;
use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Category;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use SortsRecords;

    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(Request $request): View
    {
        $status = $request->query('estado');

        $services = Service::query()
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $term) => $q->where('title', 'like', '%'.addcslashes($term, '%_').'%'))
            ->with(['image', 'category'])
            ->withCount('projects')
            ->orderBy('sort_order')->orderBy('id')
            ->get();

        return view('admin.services.index', ['services' => $services, 'status' => $status]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['status' => PublishStatus::Draft, 'robots_index' => true, 'sort_order' => Service::max('sort_order') + 1]),
            'categories' => Category::ofType(CategoryType::Service)->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = new Service;
        $this->fillAndSave($service, $request);
        ActivityLogger::log('created', "Criou o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Serviço criado.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service->load(['image', 'ogImage']),
            'categories' => Category::ofType(CategoryType::Service)->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->fillAndSave($service, $request);
        ActivityLogger::log('updated', "Editou o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Serviço guardado.');
    }

    public function toggle(Request $request, Service $service): RedirectResponse
    {
        $action = $request->validate(['action' => ['required', 'in:publish,unpublish,feature,unfeature']])['action'];

        match ($action) {
            'publish' => $service->status = PublishStatus::Published,
            'unpublish' => $service->status = PublishStatus::Draft,
            'feature' => $service->is_featured = true,
            'unfeature' => $service->is_featured = false,
        };
        $service->updated_by = $request->user()->id;
        $service->save();

        $labels = ['publish' => 'publicado', 'unpublish' => 'passado a rascunho', 'feature' => 'destacado na homepage', 'unfeature' => 'retirado da homepage'];
        ActivityLogger::log('updated', "Serviço «{$service->title}» {$labels[$action]}", $service);

        return back()->with('success', "Serviço {$labels[$action]}.");
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, Service::query());
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        ActivityLogger::log('deleted', "Eliminou o serviço «{$service->title}»", $service);

        return redirect()->route('admin.services.index')->with('success', 'Serviço eliminado.');
    }

    private function fillAndSave(Service $service, ServiceRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $service->fill($data);
        $service->updated_by = $request->user()->id;
        $service->created_by ??= $request->user()->id;
        $service->save();
    }
}
