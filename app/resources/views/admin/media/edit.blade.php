@extends('admin.layouts.app')

@section('title', 'Ficheiro de media')
@section('breadcrumbs')<li><a href="{{ route('admin.media.index') }}">Biblioteca de media</a></li><li>{{ \Illuminate\Support\Str::limit($media->title ?: $media->original_name, 40) }}</li>@endsection

@section('content')
<div class="a-form-grid">
    <div>
        <div class="a-card">
            <div class="a-card__body text-center" style="background:#f5f8f8">
                <a href="{{ $media->url() }}" target="_blank" rel="noopener"><img src="{{ $media->url('medium') }}" alt="{{ $media->alt }}" class="img-fluid rounded" style="max-height:520px"></a>
            </div>
        </div>

        <div class="a-card">
            <div class="a-card__head"><h2>Dados do ficheiro</h2>@if ($media->is_placeholder)<span class="a-badge a-badge--placeholder">Ilustrativa</span>@endif</div>
            <div class="a-card__body">
                <form method="post" action="{{ route('admin.media.update', $media) }}" novalidate>
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-8"><x-admin.input name="title" label="Título" :value="$media->title" maxlength="200" /></div>
                        <div class="col-md-4"><x-admin.select name="folder" label="Pasta" :options="$folders" :value="$media->folder" /></div>
                    </div>
                    <x-admin.input name="alt" label="Texto alternativo (ALT)" :value="$media->alt" maxlength="255" help="Descreva o que a imagem mostra." />
                    <x-admin.input name="caption" label="Legenda" :value="$media->caption" maxlength="255" />
                    <x-admin.switch name="is_placeholder" label="Imagem ilustrativa (a substituir por fotografia real)" :checked="$media->is_placeholder" />
                    <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar dados</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="a-card">
            <div class="a-card__head"><h2><i class="fas fa-exchange-alt me-2 text-muted"></i>Substituir ficheiro</h2></div>
            <div class="a-card__body">
                <p class="small text-muted">Carregue a nova imagem (ex.: a fotografia real). Todas as páginas que usam este ficheiro passam a mostrar a nova imagem, sem mais alterações.</p>
                <form method="post" action="{{ route('admin.media.replace', $media) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="file" class="form-control mb-2" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" required aria-label="Novo ficheiro" data-preview="replace_preview">
                    <div class="a-previews mb-2" id="replace_preview"></div>
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="fas fa-upload me-1"></i>Substituir</button>
                </form>
            </div>
        </div>

        <div class="a-card">
            <div class="a-card__head"><h2>Informação</h2></div>
            <div class="a-card__body">
                <dl class="a-dl mb-0">
                    <dt>Nome original</dt><dd>{{ $media->original_name }}</dd>
                    <dt>Tipo</dt><dd>{{ $media->mime_type }}</dd>
                    <dt>Tamanho</dt><dd>{{ $media->humanSize() }}@if ($media->width) · {{ $media->width }}×{{ $media->height }} px @endif</dd>
                    @if ($media->width && $media->width < 1200)
                        <dd class="text-warning small"><i class="fas fa-exclamation-triangle me-1"></i>Resolução baixa para imagens de destaque (recomendado ≥ 1600 px de largura).</dd>
                    @endif
                    <dt>Carregado</dt><dd>{{ $media->created_at->format('d/m/Y H:i') }}@if ($media->uploader) por {{ $media->uploader->name }}@endif</dd>
                    <dt>URL</dt><dd><input class="form-control form-control-sm" value="{{ $media->url() }}" readonly aria-label="URL do ficheiro" onclick="this.select()"></dd>
                </dl>
            </div>
        </div>

        <div class="a-card">
            <div class="a-card__head"><h2>Onde é utilizado ({{ count($usages) }})</h2></div>
            <div class="a-card__body">
                @if (empty($usages))
                    <p class="text-muted small mb-3">Este ficheiro não está a ser utilizado.</p>
                    <x-admin.delete :action="route('admin.media.destroy', $media)" label="Eliminar ficheiro" size="md" confirm="Eliminar definitivamente este ficheiro?" />
                @else
                    <ul class="small ps-3 mb-2">
                        @foreach ($usages as $usage)
                            <li>@if ($usage['url'])<a href="{{ $usage['url'] }}">{{ $usage['label'] }}</a>@else{{ $usage['label'] }}@endif</li>
                        @endforeach
                    </ul>
                    <p class="small text-muted mb-0"><i class="fas fa-lock me-1"></i>Ficheiros em uso não podem ser eliminados.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
