@extends('admin.layouts.app')

@section('title', 'Blocos institucionais')
@section('breadcrumbs')<li>Blocos institucionais</li>@endsection
@section('actions')
    <a href="{{ route('admin.blocks.create', ['grupo' => $group->value]) }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Novo bloco</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Grupo">
    @foreach (\App\Enums\BlockGroup::cases() as $case)
        <a href="{{ route('admin.blocks.index', ['grupo' => $case->value]) }}" class="{{ $group === $case ? 'active' : '' }}">{{ $case->label() }}<span class="count">{{ $counts[$case->value] ?? 0 }}</span></a>
    @endforeach
</nav>
<p class="small text-muted"><i class="fas fa-info-circle me-1"></i>{{ $help }}</p>

<div class="a-card">
    @if ($blocks->isEmpty())
        <div class="a-empty"><i class="fas fa-layer-group"></i>Sem blocos neste grupo.@if ($group === \App\Enums\BlockGroup::Stats)<br><small>Os indicadores só aparecem no site quando existirem dados confirmados.</small>@endif</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th style="width:30px"></th><th>Título</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
            <tbody class="a-sortable" data-sortable-url="{{ route('admin.blocks.sort') }}">
            @foreach ($blocks as $block)
                <tr data-id="{{ $block->id }}">
                    <td><i class="fas fa-grip-vertical a-drag"></i></td>
                    <td data-label="Título">
                        @if ($block->icon)<i class="{{ $block->icon }} text-muted me-2"></i>@endif
                        <a href="{{ route('admin.blocks.edit', $block) }}" class="a-title">{{ $block->title }}</a>
                        @if ($block->value)<strong class="ms-2">{{ $block->value }}</strong>@endif
                        @if ($block->subtitle)<div class="small text-muted">{{ $block->subtitle }}</div>@endif
                        @if ($block->notes)<div class="small text-danger mt-1"><i class="fas fa-sticky-note me-1"></i>{{ $block->notes }}</div>@endif
                    </td>
                    <td data-label="Estado"><x-admin.status :status="$block->is_published" /></td>
                    <td><div class="a-actions">
                        <a href="{{ route('admin.blocks.edit', $block) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                        <x-admin.delete :action="route('admin.blocks.destroy', $block)" confirm="Eliminar o bloco «{{ $block->title }}»?" />
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
