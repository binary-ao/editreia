@extends('admin.layouts.app')

@section('title', 'Galeria')
@section('breadcrumbs')<li>Galeria</li>@endsection
@section('actions')
    <a href="{{ route('gallery') }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver galeria no site</a>
@endsection

@section('content')
<div class="a-card mb-3">
    <div class="a-card__head"><h2><i class="fas fa-cloud-upload-alt me-2 text-muted"></i>Adicionar imagens</h2></div>
    <div class="a-card__body">
        <form method="post" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-lg-5">
                    <label class="a-dropzone d-block mb-0" for="gallery_files">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <strong>Arraste fotografias para aqui</strong> ou clique para escolher<br>
                        <small>JPG, PNG ou WebP · até 8 MB cada · máx. 20 ficheiros</small>
                        <input type="file" id="gallery_files" name="files[]" accept="image/jpeg,image/png,image/webp" multiple class="d-none" data-preview="gallery_previews">
                    </label>
                    <div class="a-previews" id="gallery_previews"></div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-2">
                        <div class="col-md-6"><x-admin.input name="title" label="Título / legenda" /></div>
                        <div class="col-md-6"><x-admin.input name="alt" label="Texto alternativo (ALT)" help="Descreva o conteúdo da imagem." /></div>
                        <div class="col-md-6"><x-admin.select name="category_id" label="Categoria" :options="$categories->pluck('name', 'id')" placeholder="— Nenhuma —" /></div>
                        <div class="col-md-6"><x-admin.select name="project_id" label="Associar a projecto" :options="$projects->pluck('title', 'id')" placeholder="— Nenhum —" /></div>
                    </div>
                    <x-admin.switch name="is_placeholder" label="Imagens ilustrativas (a substituir por fotografias reais)" />
                    <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Carregar para a galeria</button>
                </div>
            </div>
        </form>
    </div>
</div>

<form class="a-toolbar" method="get" action="{{ route('admin.gallery.index') }}" data-no-lock>
    <select name="categoria" class="form-select" style="max-width:220px" aria-label="Categoria">
        <option value="">Todas as categorias</option>
        @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(($filters['categoria'] ?? '') == $category->id)>{{ $category->name }}</option>@endforeach
    </select>
    <select name="projecto" class="form-select" style="max-width:260px" aria-label="Projecto">
        <option value="">Todos os projectos</option>
        <option value="nenhum" @selected(($filters['projecto'] ?? '') === 'nenhum')>Sem projecto</option>
        @foreach ($projects as $project)<option value="{{ $project->id }}" @selected(($filters['projecto'] ?? '') == $project->id)>{{ \Illuminate\Support\Str::limit($project->title, 50) }}</option>@endforeach
    </select>
    <select name="estado" class="form-select" style="max-width:200px" aria-label="Estado">
        <option value="">Todos os estados</option>
        <option value="oculta" @selected(($filters['estado'] ?? '') === 'oculta')>Ocultas</option>
        <option value="ilustrativa" @selected(($filters['estado'] ?? '') === 'ilustrativa')>Ilustrativas</option>
    </select>
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-filter me-1"></i>Filtrar</button>
    @if (array_filter($filters))<a href="{{ route('admin.gallery.index') }}" class="btn btn-link">Limpar</a>@endif
</form>

@if ($images->isEmpty())
    <div class="a-card"><div class="a-empty"><i class="far fa-images"></i>Nenhuma imagem encontrada.</div></div>
@else
    @if ($sortable)<p class="small text-muted"><i class="fas fa-arrows-alt me-1"></i>Arraste as imagens para definir a ordem na página Galeria.</p>@endif
    <div class="a-sortable-grid {{ $sortable ? 'a-sortable' : '' }}" @if ($sortable) data-sortable-url="{{ route('admin.gallery.sort') }}" data-sortable-axis="x" @endif>
        @foreach ($images as $image)
            <div class="a-media-item" data-id="{{ $image->id }}">
                <a href="{{ route('admin.gallery.edit', $image) }}" class="a-media-item__img" draggable="false"><img src="{{ $image->media->url('thumb') }}" alt="{{ $image->media->alt }}" loading="lazy" draggable="false"></a>
                @if ($image->media->is_placeholder)<span class="a-badge a-badge--placeholder">Ilustrativa</span>@endif
                <div class="a-media-item__meta">
                    <strong>{{ $image->label() }}</strong>
                    <span>{{ $image->category?->name ?? 'Sem categoria' }}@if ($image->project) · {{ \Illuminate\Support\Str::limit($image->project->title, 26) }}@endif</span>
                    <div class="mt-1">
                        @if (! $image->is_published || ! $image->show_in_gallery)<span class="a-badge a-badge--draft">Oculta na galeria</span>@endif
                    </div>
                    <div class="d-flex gap-1 mt-2">
                        <a href="{{ route('admin.gallery.edit', $image) }}" class="btn btn-sm btn-outline-primary flex-fill">Editar</a>
                        <x-admin.delete :action="route('admin.gallery.destroy', $image)" confirm="Remover esta imagem da galeria? O ficheiro continua na biblioteca de media." />
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-3">{{ $images->links() }}</div>
@endif
@endsection
