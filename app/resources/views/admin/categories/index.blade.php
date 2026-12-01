@extends('admin.layouts.app')

@section('title', 'Categorias')
@section('breadcrumbs')<li>Categorias</li>@endsection
@section('actions')
    <a href="{{ route('admin.categories.create', ['tipo' => $type->value]) }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova categoria</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Tipo de categoria">
    @foreach (\App\Enums\CategoryType::cases() as $case)
        <a href="{{ route('admin.categories.index', ['tipo' => $case->value]) }}" class="{{ $type === $case ? 'active' : '' }}">{{ $case->label() }}</a>
    @endforeach
</nav>

<div class="a-card">
    @if ($categories->isEmpty())
        <div class="a-empty"><i class="fas fa-tags"></i>Sem categorias deste tipo.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Nome</th><th>Slug</th><th>Conteúdos</th><th>Ordem</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td data-label="Nome"><a href="{{ route('admin.categories.edit', $category) }}" class="a-title">{{ $category->name }}</a>
                        @if ($category->description)<div class="small text-muted">{{ $category->description }}</div>@endif</td>
                    <td data-label="Slug" class="text-muted"><code>{{ $category->slug }}</code></td>
                    <td data-label="Conteúdos">{{ $category->usage }}</td>
                    <td data-label="Ordem">{{ $category->sort_order }}</td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.categories.destroy', $category)" confirm="Eliminar a categoria «{{ $category->name }}»? {{ $category->usage }} conteúdo(s) ficarão sem categoria." />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
