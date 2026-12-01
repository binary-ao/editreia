{{-- Conteúdo do modal "Seleccionar imagem" (carregado por AJAX). --}}
<div class="row g-3">
    <div class="col-lg-8">
        <form class="d-flex gap-2 mb-3 flex-wrap" method="get" action="{{ route('admin.media.picker') }}" data-picker-search>
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" style="max-width:240px" placeholder="Pesquisar" aria-label="Pesquisar">
            <select name="pasta" class="form-select" style="max-width:180px" aria-label="Pasta">
                <option value="">Todas as pastas</option>
                @foreach ($folders as $key => $label)<option value="{{ $key }}" @selected(($filters['pasta'] ?? '') === $key)>{{ $label }}</option>@endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
        </form>
        @if ($items->isEmpty())
            <div class="a-empty"><i class="far fa-image"></i>Nenhuma imagem encontrada.</div>
        @else
            <div class="a-media-grid">
                @foreach ($items as $item)
                    <button type="button" class="a-media-item is-selectable p-0 text-start"
                            data-pick="{{ json_encode(['id' => $item->id, 'title' => $item->title, 'thumb' => $item->url('thumb'), 'is_placeholder' => $item->is_placeholder]) }}">
                        <span class="a-media-item__img {{ $item->folder === 'logotipos' ? 'is-logo' : '' }}"><img src="{{ $item->url('thumb') }}" alt="" loading="lazy"></span>
                        @if ($item->is_placeholder)<span class="a-badge a-badge--placeholder">Ilustrativa</span>@endif
                        <span class="a-media-item__meta"><strong>{{ $item->title ?: $item->original_name }}</strong><span>@if ($item->width){{ $item->width }}×{{ $item->height }}@endif</span></span>
                    </button>
                @endforeach
            </div>
            <div class="mt-3">{{ $items->links() }}</div>
        @endif
    </div>
    <div class="col-lg-4">
        <div class="a-card">
            <div class="a-card__head"><h2>Carregar nova imagem</h2></div>
            <div class="a-card__body">
                <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" data-picker-upload>
                    <input type="file" name="files[]" class="form-control mb-2" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" required aria-label="Ficheiro">
                    <select name="folder" class="form-select mb-2" aria-label="Pasta">
                        @foreach ($folders as $key => $label)<option value="{{ $key }}" @selected(($filters['pasta'] ?? 'geral') === $key)>{{ $label }}</option>@endforeach
                    </select>
                    <input type="text" name="alt" class="form-control mb-2" placeholder="Texto alternativo (ALT)" aria-label="Texto alternativo">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_placeholder" value="1" id="pick_placeholder">
                        <label class="form-check-label small" for="pick_placeholder">Imagem ilustrativa</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-upload me-1"></i>Carregar e seleccionar</button>
                </form>
            </div>
        </div>
    </div>
</div>
