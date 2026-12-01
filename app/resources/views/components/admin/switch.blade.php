@props(['name', 'label', 'checked' => false, 'help' => null, 'id' => null])
@php
    $id = $id ?? str_replace(['.', '[', ']'], '_', $name);
    $isChecked = old('_token') !== null ? (bool) old($name) : (bool) $checked;
@endphp
<div class="mb-3">
    <div class="form-check form-switch a-switch">
        <input type="hidden" name="{{ $name }}" value="0">
        <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="1" @checked($isChecked) {{ $attributes }}>
        <label class="form-check-label" for="{{ $id }}">{{ $label }}</label>
    </div>
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
    @error($name)<div class="text-danger small">{{ $message }}</div>@enderror
</div>
