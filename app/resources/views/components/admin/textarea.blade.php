@props(['name', 'label', 'value' => null, 'rows' => 4, 'required' => false, 'help' => null, 'maxlength' => null, 'counter' => false, 'id' => null])
@php($id = $id ?? str_replace(['.', '[', ']'], '_', $name))
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}@if ($required) <span class="req">*</span>@endif</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
              @if ($required) required @endif
              @if ($maxlength) maxlength="{{ $maxlength }}" @endif
              @if ($counter) data-counter="{{ $maxlength }}" @endif>{{ old($name, $value) }}</textarea>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
