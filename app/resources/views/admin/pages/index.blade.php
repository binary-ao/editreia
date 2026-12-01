@extends('admin.layouts.app')

@section('title', 'Páginas institucionais')
@section('breadcrumbs')<li>Páginas</li>@endsection
@section('actions')
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova página</a>
@endsection

@section('content')
<div class="a-card">
    <div class="table-responsive">
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Página</th><th>Onde aparece</th><th>Estado</th><th>Actualizada</th><th class="text-end">Acções</th></tr></thead>
            <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td data-label="Página"><a href="{{ route('admin.pages.edit', $page) }}" class="a-title">{{ $page->title }}</a>
                        <div class="small text-muted"><code>{{ $page->slug }}</code>@if ($page->is_system) · <i class="fas fa-lock" title="Página do sistema"></i>@endif</div></td>
                    <td data-label="Onde aparece" class="small text-muted">{{ $usage[$page->slug] ?? 'Página própria: /p/'.$page->slug }}</td>
                    <td data-label="Estado"><x-admin.status :status="$page->is_published" /></td>
                    <td data-label="Actualizada" class="small text-muted text-nowrap">{{ $page->updated_at->format('d/m/Y H:i') }}@if ($page->editor)<br>{{ $page->editor->name }}@endif</td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        @unless ($page->is_system)
                            <x-admin.delete :action="route('admin.pages.destroy', $page)" confirm="Eliminar a página «{{ $page->title }}»?" />
                        @endunless
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-2"><i class="fas fa-lock me-1"></i>As páginas do sistema alimentam secções do website e não podem ser eliminadas (podem ser ocultadas).</p>
@endsection
