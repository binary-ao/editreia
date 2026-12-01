@extends('admin.layouts.app')

@section('title', 'Editar imagem da galeria')
@section('breadcrumbs')<li><a href="{{ route('admin.gallery.index') }}">Galeria</a></li><li>Editar</li>@endsection

@section('content')
<form method="post" action="{{ route('admin.gallery.update', $image) }}" novalidate>
    @csrf @method('PUT')
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <x-admin.input name="title" label="Título / legenda" :value="$image->title" maxlength="200" />
                <x-admin.textarea name="description" label="Descrição" :value="$image->description" rows="3" maxlength="500" />
                <x-admin.input name="alt" label="Texto alternativo (ALT)" :value="$image->media->alt" help="Importante para acessibilidade e SEO." />
                <div class="row">
                    <div class="col-md-6"><x-admin.select name="category_id" label="Categoria" :options="$categories->pluck('name', 'id')" :value="$image->category_id" placeholder="— Nenhuma —" /></div>
                    <div class="col-md-6"><x-admin.select name="project_id" label="Projecto" :options="$projects->pluck('title', 'id')" :value="$image->project_id" placeholder="— Nenhum —" /></div>
                </div>
                <x-admin.input name="sort_order" label="Ordem" type="number" :value="$image->sort_order" min="0" />
            </div>
        </div>
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <a href="{{ $image->media->url() }}" target="_blank"><img src="{{ $image->media->url('medium') }}" alt="{{ $image->media->alt }}" class="img-fluid rounded mb-3"></a>
                    <x-admin.switch name="is_published" label="Publicada" :checked="$image->is_published" />
                    <x-admin.switch name="show_in_gallery" label="Mostrar na página Galeria" :checked="$image->show_in_gallery" help="Desligado: a imagem aparece só na página do projecto." />
                    <x-admin.switch name="is_placeholder" label="Imagem ilustrativa (a substituir)" :checked="$image->media->is_placeholder" />
                    <button type="submit" class="btn btn-primary w-100 mb-2"><i class="far fa-save me-1"></i>Guardar</button>
                    <a href="{{ route('admin.media.edit', $image->media) }}" class="btn btn-light w-100"><i class="fas fa-exchange-alt me-1"></i>Substituir o ficheiro</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
