{{-- Campo de selecção de imagem da biblioteca de media (com pré-visualização). --}}
@props(['name', 'label', 'media' => null, 'help' => null, 'folder' => null, 'required' => false])
@php
    $id = str_replace(['.', '[', ']'], '_', $name);
    $selectedId = old($name, $media?->id);
    $selected = $selectedId && (int) $selectedId !== $media?->id ? \App\Models\Media::find($selectedId) : $media;
    $pickerUrl = route('admin.media.picker', array_filter(['pasta' => $folder]));
@endphp
<div class="mb-3">
    <span class="form-label d-block" id="{{ $id }}_label">{{ $label }}@if ($required) <span class="req">*</span>@endif</span>
    <div class="a-media-field @error($name) border-danger @enderror" role="group" aria-labelledby="{{ $id }}_label">
        <input type="hidden" name="{{ $name }}" id="{{ $id }}" value="{{ $selected?->id }}">
        <div class="a-media-field__preview">
            @if ($selected)
                <img src="{{ $selected->url('thumb') }}" alt="{{ $selected->title }}">
            @else
                <div class="a-media-field__empty"><i class="far fa-image"></i>Nenhuma imagem seleccionada</div>
            @endif
        </div>
        <div class="small text-muted mt-1 a-media-field__caption">
            @if ($selected){{ $selected->title }}@if ($selected->is_placeholder) · ilustrativa @endif @endif
        </div>
        <div class="a-media-field__actions">
            <button type="button" class="btn btn-sm btn-outline-primary" data-media-open="{{ $pickerUrl }}"><i class="far fa-images me-1"></i>Escolher / carregar</button>
            <button type="button" class="btn btn-sm btn-outline-secondary {{ $selected ? '' : 'd-none' }}" data-media-clear><i class="fas fa-times me-1"></i>Remover</button>
            @if ($selected)
                <a href="{{ route('admin.media.edit', $selected) }}" class="btn btn-sm btn-link" target="_blank">Editar ficheiro</a>
            @endif
        </div>
    </div>
    @error($name)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
