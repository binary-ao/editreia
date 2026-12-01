@extends('admin.layouts.app')

@php($editing = $service->exists)
@section('title', $editing ? 'Editar serviço' : 'Novo serviço')
@section('breadcrumbs')<li><a href="{{ route('admin.services.index') }}">Serviços</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($service->title, 40) : 'Novo' }}</li>@endsection
@section('actions')
    @if ($editing && $service->isPublished())
        <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $service->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título" :value="$service->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$service->slug" data-slug-from="title" help="Parte final do URL: /servicos/slug." />
                    <x-admin.textarea name="excerpt" label="Descrição curta" :value="$service->excerpt" rows="2" maxlength="500" counter help="Usada nos cartões de serviço e no cabeçalho da página." />
                    <x-admin.editor name="body" label="Descrição detalhada" :value="$service->body" />
                    <x-admin.textarea name="highlights" label="O que inclui (pontos-chave)" :value="$service->highlights" rows="6" help="Um item por linha." />
                </div>
            </div>
            <x-admin.seo :model="$service" :url="url('/servicos/'.($service->slug ?: 'novo-servico'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2>@if ($editing)<x-admin.status :status="$service->status" />@endif</div>
                <div class="a-card__body">
                    <x-admin.switch name="is_featured" label="Mostrar na homepage" :checked="$service->is_featured" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$service->sort_order ?? 0" min="0" />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $service->status === \App\Enums\PublishStatus::Published ? 'Guardar e manter publicado' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $service->status === \App\Enums\PublishStatus::Published ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Apresentação</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="image_id" label="Imagem" :media="$service->image" folder="servicos" />
                    <x-admin.input name="icon" label="Ícone" :value="$service->icon" placeholder="fas fa-building" help="Classe Font Awesome 5 (ex.: fas fa-tools, fas fa-drafting-compass)." />
                    <x-admin.select name="category_id" label="Categoria" :options="$categories->pluck('name', 'id')" :value="$service->category_id" placeholder="— Sem categoria —" />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.services.destroy', $service)" label="Eliminar serviço" size="md" confirm="Eliminar o serviço «{{ $service->title }}»?" />
    </div>
@endif
@endsection
