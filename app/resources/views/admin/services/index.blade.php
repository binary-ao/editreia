@extends('admin.layouts.app')

@section('title', 'Serviços')
@section('breadcrumbs')<li>Serviços</li>@endsection
@section('actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo serviço</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Filtrar por estado">
    @foreach (['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos'] as $key => $label)
        <a href="{{ route('admin.services.index', array_filter(['estado' => $key])) }}" class="{{ (string) $status === (string) $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>

<div class="a-card">
    @if ($services->isEmpty())
        <div class="a-empty"><i class="fas fa-hard-hat"></i>Nenhum serviço.</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:80px"></th><th>Serviço</th><th>Estado</th><th>Projectos</th><th class="text-end">Acções</th></tr></thead>
                <tbody @if (! $status) class="a-sortable" data-sortable-url="{{ route('admin.services.sort') }}" @endif>
                @foreach ($services as $service)
                    <tr data-id="{{ $service->id }}">
                        <td>@if (! $status)<i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i>@endif</td>
                        <td>@if ($service->image)<img src="{{ $service->image->url('thumb') }}" alt="" class="a-thumb" draggable="false">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Serviço">
                            <a href="{{ route('admin.services.edit', $service) }}" class="a-title">{{ $service->title }}</a>
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($service->excerpt, 90) }}</div>
                        </td>
                        <td data-label="Estado">
                            <x-admin.status :status="$service->status" />
                            @if ($service->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                        </td>
                        <td data-label="Projectos" class="text-muted">{{ $service->projects_count }}</td>
                        <td>
                            <div class="a-actions">
                                @if ($service->isPublished())
                                    <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sm btn-light" target="_blank" title="Ver no site" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                @endif
                                <form method="post" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')
                                    <input type="hidden" name="action" value="{{ $service->is_featured ? 'unfeature' : 'feature' }}">
                                    <button class="btn btn-sm btn-light" type="submit" title="{{ $service->is_featured ? 'Retirar da homepage' : 'Mostrar na homepage' }}" aria-label="Destacar"><i class="{{ $service->is_featured ? 'fas' : 'far' }} fa-star text-warning"></i></button>
                                </form>
                                <form method="post" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')
                                    <input type="hidden" name="action" value="{{ $service->status === \App\Enums\PublishStatus::Published ? 'unpublish' : 'publish' }}">
                                    <button class="btn btn-sm btn-light" type="submit">{{ $service->status === \App\Enums\PublishStatus::Published ? 'Despublicar' : 'Publicar' }}</button>
                                </form>
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                <x-admin.delete :action="route('admin.services.destroy', $service)" confirm="Eliminar o serviço «{{ $service->title }}»? Deixará de aparecer no site e nos projectos associados." />
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@if (! $status)<p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Arraste as linhas para definir a ordem dos serviços no site.</p>@endif
@endsection
