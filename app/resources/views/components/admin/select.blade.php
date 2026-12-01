@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null, 'required' => false, 'help' => null, 'id' => null])
@php
    $id = $id ?? str_replace(['.', '[', ']'], '_', $name);
    $current = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}@if ($required) <span class="req">*</span>@endif</label>
    <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }} @if ($required) required @endif>
        @if ($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected($current === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
    </select>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
