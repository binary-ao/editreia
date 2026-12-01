@extends('admin.layouts.app')

@php($editing = $project->exists)
@section('title', $editing ? 'Editar projecto' : 'Novo projecto')
@section('breadcrumbs')<li><a href="{{ route('admin.projects.index') }}">Projectos</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($project->title, 40) : 'Novo' }}</li>@endsection
@section('actions')
    @if ($editing && $project->isPublished())
        <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver no site</a>
    @endif
@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ $project->status?->value ?? 'draft' }}">

    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.input name="title" label="Nome do projecto" :value="$project->title" required maxlength="200" />
                    <x-admin.input name="slug" label="Endereço (slug)" :value="$project->slug" data-slug-from="title" help="Parte final do URL: /projectos/slug. Gerado a partir do nome se ficar vazio." />
                    <x-admin.textarea name="excerpt" label="Resumo" :value="$project->excerpt" rows="2" maxlength="500" counter help="Aparece nos cartões e no cabeçalho da página do projecto." />
                    <x-admin.editor name="description" label="Descrição" :value="$project->description" />

                    <div class="row">
                        <div class="col-md-6"><x-admin.textarea name="challenge" label="Desafio" :value="$project->challenge" rows="4" /></div>
                        <div class="col-md-6"><x-admin.textarea name="solution" label="Solução executada" :value="$project->solution" rows="4" /></div>
                    </div>
                    <x-admin.textarea name="scope" label="Trabalhos executados" :value="$project->scope" rows="5" help="Um item por linha." />
                    <x-admin.textarea name="technical_info" label="Informações técnicas" :value="$project->technical_info" rows="3" help="Uma por linha, no formato «Rótulo: valor» (ex.: Área de construção: 250 m²). Só publique dados confirmados." />
                </div>
            </div>

            <x-admin.seo :model="$project" :url="url('/projectos/'.($project->slug ?: 'novo-projecto'))" />
        </div>

        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head">
                    <h2>Publicação</h2>
                    @if ($editing)<x-admin.status :status="$project->status" />@endif
                </div>
                <div class="a-card__body">
                    <x-admin.input name="published_at" label="Data de publicação" type="datetime-local" :value="$project->published_at?->format('Y-m-d\TH:i')" help="Vazio = imediatamente ao publicar. Uma data futura agenda a publicação." />
                    <x-admin.switch name="is_featured" label="Destacar na homepage" :checked="$project->is_featured" />
                    <x-admin.switch name="is_illustrative" label="Conteúdo ou imagens ilustrativas" :checked="$project->is_illustrative" help="Mostra um aviso discreto no site. Use enquanto o projecto não tiver fotografias reais confirmadas." />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$project->sort_order ?? 0" min="0" help="Menor número = aparece primeiro." />
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="publish" class="btn btn-primary"><i class="fas fa-globe me-1"></i>{{ $project->status === \App\Enums\PublishStatus::Published ? 'Guardar e manter publicado' : 'Publicar' }}</button>
                        <button type="submit" name="action" value="draft" class="btn btn-outline-secondary"><i class="far fa-save me-1"></i>{{ $project->status === \App\Enums\PublishStatus::Published ? 'Despublicar (rascunho)' : 'Guardar rascunho' }}</button>
                    </div>
                </div>
            </div>

            <div class="a-card">
                <div class="a-card__head"><h2>Ficha do projecto</h2></div>
                <div class="a-card__body">
                    <x-admin.select name="category_id" label="Categoria" :options="$categories->pluck('name', 'id')" :value="$project->category_id" placeholder="— Sem categoria —"
                                    help="Gerir em Categorias." />
                    <x-admin.select name="project_status" label="Estado da obra" :options="\App\Enums\ProjectStatus::options()" :value="$project->project_status" placeholder="— Não indicar —" />
                    <x-admin.input name="location" label="Localização" :value="$project->location" />
                    <div class="row g-2">
                        <div class="col-5"><x-admin.input name="year" label="Ano" type="number" :value="$project->year" min="1990" /></div>
                        <div class="col-7"><x-admin.input name="period_label" label="Período" :value="$project->period_label" placeholder="ex.: 2023 – 2024" /></div>
                    </div>
                    <x-admin.input name="client_name" label="Cliente" :value="$project->client_name" />
                    <x-admin.switch name="show_client" label="Mostrar o cliente no site" :checked="$project->show_client" help="Active apenas com autorização do cliente." />

                    <span class="form-label d-block">Serviços envolvidos</span>
                    @php($selectedServices = collect(old('service_ids', $project->services?->pluck('id')->all() ?? []))->map(fn ($v) => (int) $v)->all())
                    <div class="border rounded p-2 mb-3" style="max-height:200px;overflow:auto">
                        @foreach ($services as $service)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="service_ids[]" value="{{ $service->id }}" id="svc{{ $service->id }}" @checked(in_array($service->id, $selectedServices, true))>
                                <label class="form-check-label" for="svc{{ $service->id }}">{{ $service->title }} @if ($service->status !== \App\Enums\PublishStatus::Published)<small class="text-muted">(rascunho)</small>@endif</label>
                            </div>
                        @endforeach
                    </div>

                    <x-admin.media name="cover_id" label="Imagem de capa" :media="$project->cover" folder="projectos" help="Também pode definir a capa a partir da galeria do projecto." />
                </div>
            </div>
        </div>
    </div>
</form>

@if ($editing)
    {{-- Galeria do projecto (formulários independentes do formulário principal) --}}
    <div class="a-card mt-3" id="galeria">
        <div class="a-card__head">
            <h2><i class="far fa-images me-2 text-muted"></i>Galeria do projecto ({{ $project->images->count() }})</h2>
            <small class="text-muted">Arraste as imagens para as reordenar.</small>
        </div>
        <div class="a-card__body">
            <form method="post" action="{{ route('admin.projects.images.store', $project) }}" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label class="a-dropzone d-block mb-0" for="project_files">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <strong>Arraste fotografias para aqui</strong> ou clique para escolher<br>
                            <small>JPG, PNG ou WebP · até 8 MB cada · máx. 20 ficheiros</small>
                            <input type="file" id="project_files" name="files[]" accept="image/jpeg,image/png,image/webp" multiple class="d-none" data-preview="project_previews">
                        </label>
                        <div class="a-previews" id="project_previews"></div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row g-2">
                            <div class="col-md-6"><x-admin.input name="title" label="Legenda (opcional)" id="img_title" /></div>
                            <div class="col-md-6">
                                <x-admin.select name="category_id" label="Categoria na galeria" :options="$galleryCategories->pluck('name', 'id')" placeholder="— Nenhuma —" id="img_cat" />
                            </div>
                        </div>
                        <x-admin.switch name="is_placeholder" label="Imagens ilustrativas (a substituir)" id="img_placeholder" />
                        <input type="hidden" name="show_in_gallery" value="1">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Carregar imagens</button>
                    </div>
                </div>
            </form>

            @if ($project->images->isEmpty())
                <div class="a-empty"><i class="far fa-images"></i>Este projecto ainda não tem imagens.</div>
            @else
                <div class="a-sortable-grid a-sortable" data-sortable-url="{{ route('admin.projects.images.sort', $project) }}" data-sortable-axis="x">
                    @foreach ($project->images as $image)
                        <div class="a-media-item" data-id="{{ $image->id }}">
                            <span class="a-media-item__img"><img src="{{ $image->media->url('thumb') }}" alt="{{ $image->media->alt }}" draggable="false"></span>
                            @if ($project->cover_id === $image->media_id)
                                <span class="a-badge a-badge--published"><i class="fas fa-check"></i>Capa</span>
                            @elseif ($image->media->is_placeholder)
                                <span class="a-badge a-badge--placeholder">Ilustrativa</span>
                            @endif
                            <div class="a-media-item__meta">
                                <form method="post" action="{{ route('admin.projects.images.update', [$project, $image]) }}" class="mb-2" data-no-lock>
                                    @csrf @method('PUT')
                                    <input type="text" name="title" value="{{ $image->title }}" class="form-control form-control-sm mb-1" placeholder="Legenda" aria-label="Legenda">
                                    <input type="text" name="alt" value="{{ $image->media->alt }}" class="form-control form-control-sm mb-1" placeholder="Texto alternativo (ALT)" aria-label="Texto alternativo">
                                    <div class="form-check form-check-sm small">
                                        <input type="hidden" name="is_published" value="0">
                                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub{{ $image->id }}" @checked($image->is_published)>
                                        <label class="form-check-label" for="pub{{ $image->id }}">Visível</label>
                                    </div>
                                    <div class="form-check small">
                                        <input type="hidden" name="show_in_gallery" value="0">
                                        <input class="form-check-input" type="checkbox" name="show_in_gallery" value="1" id="gal{{ $image->id }}" @checked($image->show_in_gallery)>
                                        <label class="form-check-label" for="gal{{ $image->id }}">Na página Galeria</label>
                                    </div>
                                    <button class="btn btn-sm btn-light w-100 mt-1" type="submit">Guardar</button>
                                </form>
                                <div class="d-flex gap-1">
                                    @if ($project->cover_id !== $image->media_id)
                                        <form method="post" action="{{ route('admin.projects.images.cover', [$project, $image]) }}" class="flex-fill">@csrf
                                            <button class="btn btn-sm btn-outline-primary w-100" type="submit" title="Definir como capa">Capa</button>
                                        </form>
                                    @endif
                                    <x-admin.delete :action="route('admin.projects.images.destroy', [$project, $image])" confirm="Remover esta imagem do projecto? O ficheiro continua na biblioteca de media." />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.projects.destroy', $project)" label="Enviar projecto para o lixo" size="md" confirm="Enviar o projecto «{{ $project->title }}» para o lixo? Poderá restaurá-lo depois." />
    </div>
@endif
@endsection
