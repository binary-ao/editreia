@props(['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'help' => null, 'maxlength' => null, 'counter' => false, 'id' => null])
@php
    $id = $id ?? str_replace(['.', '[', ']'], '_', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}@if ($required) <span class="req">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($errorKey, $value) }}"
           {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($errorKey)]) }}
           @if ($required) required @endif
           @if ($maxlength) maxlength="{{ $maxlength }}" @endif
           @if ($counter) data-counter="{{ $maxlength }}" @endif
           @if ($help) aria-describedby="{{ $id }}_help" @endif>
    @error($errorKey)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text" id="{{ $id }}_help">{{ $help }}</div>@endif
</div>
