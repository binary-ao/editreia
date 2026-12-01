@extends('admin.layouts.app')

@section('title', 'Biblioteca de media')
@section('breadcrumbs')<li>Biblioteca de media</li>@endsection

@section('content')
@if ($placeholderCount > 0)
    <div class="alert alert-warning small d-flex gap-2 align-items-start">
        <i class="fas fa-exclamation-triangle mt-1"></i>
        <div>Existem <strong>{{ $placeholderCount }}</strong> imagens ilustrativas a substituir por fotografias reais.
            <a href="{{ route('admin.media.index', ['estado' => 'ilustrativa']) }}">Ver lista</a>. Para substituir: abra a imagem e use «Substituir ficheiro» — todas as páginas que a usam ficam actualizadas.</div>
    </div>
@endif

<div class="a-card mb-3">
    <div class="a-card__head"><h2><i class="fas fa-cloud-upload-alt me-2 text-muted"></i>Carregar ficheiros</h2></div>
    <div class="a-card__body">
        <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-lg-5">
                    <label class="a-dropzone d-block mb-0" for="media_files">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <strong>Arraste ficheiros para aqui</strong> ou clique para escolher<br>
                        <small>JPG, PNG, WebP, GIF ou SVG · até 8 MB · máx. 20</small>
                        <input type="file" id="media_files" name="files[]" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" multiple class="d-none" data-preview="media_previews">
                    </label>
                    <div class="a-previews" id="media_previews"></div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-2">
                        <div class="col-md-6"><x-admin.select name="folder" label="Pasta" :options="$folders" value="geral" /></div>
                        <div class="col-md-6"><x-admin.input name="title" label="Título (opcional)" /></div>
                    </div>
                    <x-admin.input name="alt" label="Texto alternativo (ALT)" help="Descrição da imagem para leitores de ecrã e motores de busca." />
                    <x-admin.switch name="is_placeholder" label="Imagem ilustrativa (a substituir mais tarde)" />
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Carregar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<form class="a-toolbar" method="get" action="{{ route('admin.media.index') }}" role="search" data-no-lock>
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" style="max-width:260px" placeholder="Pesquisar" aria-label="Pesquisar">
    <select name="pasta" class="form-select" style="max-width:200px" aria-label="Pasta">
        <option value="">Todas as pastas</option>
        @foreach ($folders as $key => $label)<option value="{{ $key }}" @selected(($filters['pasta'] ?? '') === $key)>{{ $label }}</option>@endforeach
    </select>
    <select name="estado" class="form-select" style="max-width:200px" aria-label="Estado">
        <option value="">Todas</option>
        <option value="ilustrativa" @selected(($filters['estado'] ?? '') === 'ilustrativa')>Só ilustrativas</option>
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-filter me-1"></i>Filtrar</button>
    @if (array_filter($filters))<a href="{{ route('admin.media.index') }}" class="btn btn-link">Limpar</a>@endif
</form>

@if ($items->isEmpty())
    <div class="a-card"><div class="a-empty"><i class="fas fa-photo-video"></i>Nenhum ficheiro.</div></div>
@else
    <div class="a-media-grid">
        @foreach ($items as $item)
            <a href="{{ route('admin.media.edit', $item) }}" class="a-media-item text-reset">
                <span class="a-media-item__img {{ $item->folder === 'logotipos' || $item->isSvg() ? 'is-logo' : '' }}"><img src="{{ $item->url('thumb') }}" alt="{{ $item->alt }}" loading="lazy"></span>
                @if ($item->is_placeholder)<span class="a-badge a-badge--placeholder">Ilustrativa</span>@endif
                <span class="a-media-item__meta">
                    <strong title="{{ $item->title }}">{{ $item->title ?: $item->original_name }}</strong>
                    <span>{{ strtoupper($item->extension) }} · {{ $item->humanSize() }}@if ($item->width) · {{ $item->width }}×{{ $item->height }}@endif</span>
                </span>
            </a>
        @endforeach
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endif
@endsection
