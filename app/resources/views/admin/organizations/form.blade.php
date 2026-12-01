@extends('admin.layouts.app')

@php
    $editing = $organization->exists;
    $label = $organization->type->label();
    $plural = $type === 'clientes' ? 'Clientes' : 'Parceiros';
@endphp
@section('title', $editing ? "Editar $label" : "Novo $label")
@section('breadcrumbs')<li><a href="{{ route('admin.organizations.index', $type) }}">{{ $plural }}</a></li><li>{{ $editing ? $organization->name : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.organizations.update', $organization) : route('admin.organizations.store', $type) }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <x-admin.input name="name" label="Nome" :value="$organization->name" required maxlength="200" />
                <x-admin.input name="region" label="Localidade / província" :value="$organization->region" />
                <x-admin.textarea name="description" label="Descrição" :value="$organization->description" rows="3" maxlength="500" counter />
                <x-admin.input name="website" label="Website" type="url" :value="$organization->website" placeholder="https://" />
                <x-admin.input name="sort_order" label="Ordem" type="number" :value="$organization->sort_order ?? 0" min="0" />
            </div>
        </div>
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.media name="logo_id" label="Logótipo" :media="$organization->logo" folder="logotipos" help="PNG transparente ou SVG. Use apenas com autorização." />
                    <x-admin.switch name="is_published" label="Publicado" :checked="$organization->is_published" />
                    <x-admin.switch name="is_featured" label="Mostrar na homepage" :checked="$organization->is_featured" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
