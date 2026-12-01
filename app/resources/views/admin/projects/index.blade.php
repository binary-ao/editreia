@extends('admin.layouts.app')

@section('title', 'Projectos')
@section('breadcrumbs')<li>Projectos</li>@endsection
@section('actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo projecto</a>
@endsection

@section('content')
@php($estado = $filters['estado'] ?? null)
<nav class="a-tabs" aria-label="Filtrar por estado">
    @foreach (['' => 'Todos', 'published' => 'Publicados', 'draft' => 'Rascunhos', 'destaque' => 'Destacados', 'lixo' => 'Lixo ('.$trashCount.')'] as $key => $label)
        <a href="{{ route('admin.projects.index', array_filter(['estado' => $key, 'q' => $filters['q'] ?? null])) }}" class="{{ (string) $estado === (string) $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>

<form class="a-toolbar" method="get" action="{{ route('admin.projects.index') }}" role="search" data-no-lock>
    @if ($estado)<input type="hidden" name="estado" value="{{ $estado }}">@endif
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" style="max-width:280px" placeholder="Pesquisar por nome ou local" aria-label="Pesquisar">
    <select name="categoria" class="form-select" style="max-width:240px" aria-label="Categoria">
        <option value="">Todas as categorias</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(($filters['categoria'] ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-filter me-1"></i>Filtrar</button>
    @if (array_filter($filters))<a href="{{ route('admin.projects.index') }}" class="btn btn-link">Limpar</a>@endif
</form>

<div class="a-card">
    @if ($projects->isEmpty())
        <div class="a-empty"><i class="fas fa-building"></i>Nenhum projecto encontrado.
            @if ($estado !== 'lixo')<div class="mt-3"><a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">Criar o primeiro projecto</a></div>@endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:80px"></th><th>Projecto</th><th>Categoria</th><th>Estado</th><th>Imagens</th><th class="text-end">Acções</th></tr></thead>
                <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>
                            @if ($project->cover)<img src="{{ $project->cover->url('thumb') }}" alt="" class="a-thumb">@else<span class="a-thumb d-inline-block"></span>@endif
                        </td>
                        <td data-label="Projecto">
                            @if ($project->trashed())
                                <span class="a-title">{{ $project->title }}</span>
                            @else
                                <a href="{{ route('admin.projects.edit', $project) }}" class="a-title">{{ $project->title }}</a>
                            @endif
                            <div class="small text-muted">{{ $project->location }}</div>
                        </td>
                        <td data-label="Categoria" class="text-muted">{{ $project->category?->name ?? '—' }}</td>
                        <td data-label="Estado">
                            <x-admin.status :status="$project->status" />
                            @if ($project->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Destaque</span>@endif
                            @if ($project->is_illustrative)<span class="a-badge a-badge--placeholder">Ilustrativo</span>@endif
                        </td>
                        <td data-label="Imagens" class="text-muted">{{ $project->images_count }}</td>
                        <td>
                            <div class="a-actions">
                                @if ($project->trashed())
                                    <form method="post" action="{{ route('admin.projects.restore', $project->id) }}">@csrf
                                        <button class="btn btn-sm btn-outline-primary" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($project->isPublished())
                                        <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-sm btn-light" target="_blank" title="Ver no site" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.projects.toggle', $project) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $project->is_featured ? 'unfeature' : 'feature' }}">
                                        <button class="btn btn-sm btn-light" type="submit" title="{{ $project->is_featured ? 'Retirar destaque' : 'Destacar na homepage' }}" aria-label="Destacar"><i class="{{ $project->is_featured ? 'fas' : 'far' }} fa-star text-warning"></i></button>
                                    </form>
                                    <form method="post" action="{{ route('admin.projects.toggle', $project) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $project->status === \App\Enums\PublishStatus::Published ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $project->status === \App\Enums\PublishStatus::Published ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary" title="Editar" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.projects.destroy', $project)" confirm="Enviar o projecto «{{ $project->title }}» para o lixo? Poderá restaurá-lo depois." />
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $projects->links() }}</div>
@endsection
