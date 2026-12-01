@extends('admin.layouts.app')

@php($editing = $category->exists)
@section('title', $editing ? 'Editar categoria' : 'Nova categoria')
@section('breadcrumbs')<li><a href="{{ route('admin.categories.index', ['tipo' => $category->type->value]) }}">Categorias</a></li><li>{{ $editing ? $category->name : 'Nova' }}</li>@endsection

@section('content')
<div class="a-card" style="max-width:720px">
    <div class="a-card__body">
        <form method="post" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif
            @if ($editing)
                <p class="text-muted">Tipo: <strong>{{ $category->type->label() }}</strong></p>
            @else
                <x-admin.select name="type" label="Tipo" :options="\App\Enums\CategoryType::options()" :value="$category->type" required />
            @endif
            <x-admin.input name="name" label="Nome" :value="$category->name" required maxlength="120" />
            <x-admin.input name="slug" label="Slug" :value="$category->slug" data-slug-from="name" help="Usado nos filtros do site (ex.: /projectos?categoria=slug)." />
            <x-admin.textarea name="description" label="Descrição" :value="$category->description" rows="2" maxlength="500" />
            <x-admin.input name="sort_order" label="Ordem" type="number" :value="$category->sort_order ?? 0" min="0" />
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.categories.index', ['tipo' => $category->type->value]) }}" class="btn btn-light">Cancelar</a>
        </form>
    </div>
</div>
@endsection
