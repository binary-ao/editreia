@extends('admin.layouts.app')

@php($editing = $page->exists)
@section('title', $editing ? 'Editar página' : 'Nova página')
@section('breadcrumbs')<li><a href="{{ route('admin.pages.index') }}">Páginas</a></li><li>{{ $editing ? $page->title : 'Nova' }}</li>@endsection

@section('content')
@if ($usage)
    <div class="alert alert-info small"><i class="fas fa-map-marker-alt me-1"></i><strong>Onde aparece:</strong> {{ $usage }}</div>
@endif

<form method="post" action="{{ $editing ? route('admin.pages.update', $page) : route('admin.pages.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Título" :value="$page->title" required maxlength="200" />
                    @if ($page->is_system)
                        <p class="small text-muted">Slug: <code>{{ $page->slug }}</code> (fixo, usado pelo website)</p>
                    @else
                        <x-admin.input name="slug" label="Endereço (slug)" :value="$page->slug" data-slug-from="title" help="A página fica disponível em /p/slug." />
                    @endif
                    <x-admin.input name="subtitle" label="Subtítulo" :value="$page->subtitle" maxlength="255" help="Mostrado no cabeçalho da página." />
                    <x-admin.textarea name="excerpt" label="Resumo" :value="$page->excerpt" rows="3" maxlength="600" counter />
                    <x-admin.editor name="body" label="Conteúdo" :value="$page->body" />
                </div>
            </div>
            <x-admin.seo :model="$page" :url="url($page->slug ? '/p/'.$page->slug : '/')" />
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicada" :checked="$page->is_published" />
                    <x-admin.media name="image_id" label="Imagem" :media="$page->image" folder="institucional" help="Usada no cabeçalho da página." />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
