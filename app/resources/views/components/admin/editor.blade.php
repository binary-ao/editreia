{{-- Editor de texto rico simples. O HTML é sanitizado no servidor (lista branca). --}}
@props(['name', 'label', 'value' => null, 'help' => null])
@php
    $id = str_replace(['.', '[', ']'], '_', $name);
    $html = app(\App\Support\HtmlSanitizer::class)->clean(old($name, $value));
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $id }}_area">{{ $label }}</label>
    <div class="a-editor @error($name) is-invalid @enderror">
        <div class="a-editor__bar" role="toolbar" aria-label="Formatação">
            <button type="button" data-cmd="formatBlock" data-value="<p>" title="Parágrafo"><i class="fas fa-paragraph"></i></button>
            <button type="button" data-cmd="formatBlock" data-value="<h2>" title="Título">H2</button>
            <button type="button" data-cmd="formatBlock" data-value="<h3>" title="Subtítulo">H3</button>
            <button type="button" data-cmd="bold" title="Negrito"><i class="fas fa-bold"></i></button>
            <button type="button" data-cmd="italic" title="Itálico"><i class="fas fa-italic"></i></button>
            <button type="button" data-cmd="insertUnorderedList" title="Lista"><i class="fas fa-list-ul"></i></button>
            <button type="button" data-cmd="insertOrderedList" title="Lista numerada"><i class="fas fa-list-ol"></i></button>
            <button type="button" data-cmd="createLink" title="Ligação"><i class="fas fa-link"></i></button>
            <button type="button" data-cmd="unlink" title="Remover ligação"><i class="fas fa-unlink"></i></button>
            <button type="button" data-cmd="removeFormat" title="Limpar formatação"><i class="fas fa-eraser"></i></button>
        </div>
        <div class="a-editor__area" id="{{ $id }}_area" contenteditable="true" role="textbox" aria-multiline="true">{!! $html !!}</div>
        <textarea name="{{ $name }}" id="{{ $id }}" class="d-none">{{ $html }}</textarea>
    </div>
    @error($name)<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
