@extends('admin.layouts.app')

@php $isHome = $section === 'homepage'; @endphp
@section('title', $isHome ? 'Homepage' : 'Configurações')
@section('breadcrumbs')<li>{{ $isHome ? 'Homepage' : 'Configurações' }}</li>@endsection
@section('actions')
    <a href="{{ route('home') }}" target="_blank" class="btn btn-light"><i class="fas fa-external-link-alt me-1"></i>Ver website</a>
@endsection

@section('content')
@unless ($isHome)
    <nav class="a-tabs" aria-label="Secções">
        @foreach ($sections as $key => $sec)
            <a href="{{ route('admin.settings.edit', $key) }}" class="{{ $section === $key ? 'active' : '' }}"><i class="fas {{ $sec['icon'] }} me-1"></i>{{ $sec['title'] }}</a>
        @endforeach
    </nav>
@else
    <div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>
        Os serviços e projectos da homepage são os marcados como «destaque» nos respectivos módulos. Clientes e parceiros: opção «Mostrar na homepage». Escreva <code>*texto*</code> no título do hero para o destacar a amarelo.
    </div>
@endunless

<form method="post" action="{{ $isHome ? route('admin.homepage.update') : route('admin.settings.update', $section) }}" novalidate>
    @csrf @method('PUT')
    <div class="a-card">
        <div class="a-card__body">
            <div class="row">
                @foreach ($config['fields'] as $key => $field)
                    @php
                        $name = str_replace('.', '__', $key);
                        $value = $values[$key] ?? null;
                        $wide = in_array($field['type'], ['textarea', 'media'], true);
                    @endphp
                    @if (! empty($field['section']))
                        <div class="col-12"><div class="a-section-title">{{ $field['section'] }}</div></div>
                    @endif
                    <div class="{{ $field['type'] === 'media' ? 'col-md-6 col-xl-4' : ($wide ? 'col-12' : 'col-md-6') }}">
                        @if ($field['type'] === 'textarea')
                                <x-admin.textarea :name="$name" :label="$field['label']" :value="$value" rows="3" :maxlength="$field['max'] ?? null" :counter="isset($field['max'])" :help="$field['help'] ?? null" :required="! empty($field['required'])" />
                            @elseif ($field['type'] === 'media')
                                <x-admin.media :name="$name" :label="$field['label']" :media="$value ? \App\Models\Media::find($value) : null" :help="$field['help'] ?? null" :folder="$isHome ? 'homepage' : null" />
                            @elseif ($field['type'] === 'boolean')
                                <x-admin.switch :name="$name" :label="$field['label']" :checked="(bool) (int) $value" :help="$field['help'] ?? null" />
                            @else
                                <x-admin.input :name="$name" :label="$field['label']" :value="$value" :type="$field['type'] === 'number' ? 'number' : $field['type']" :maxlength="$field['max'] ?? null" :counter="isset($field['max'])" :help="$field['help'] ?? null" :required="! empty($field['required'])" />
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar alterações</button>
    </div>
</form>
@endsection
