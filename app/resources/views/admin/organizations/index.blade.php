@extends('admin.layouts.app')

@php($plural = $orgType === \App\Enums\OrganizationType::Client ? 'Clientes' : 'Parceiros')
@section('title', $plural)
@section('breadcrumbs')<li>{{ $plural }}</li>@endsection
@section('actions')
    <a href="{{ route('admin.organizations.create', $type) }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Adicionar {{ mb_strtolower($orgType->label()) }}</a>
@endsection

@section('content')
<div class="alert alert-info small"><i class="fas fa-info-circle me-1"></i>Publique apenas relações comerciais confirmadas e logótipos com autorização de uso. Sem logótipo, o site mostra as iniciais.</div>
<div class="a-card">
    @if ($organizations->isEmpty())
        <div class="a-empty"><i class="fas fa-landmark"></i>Ainda não existem {{ mb_strtolower($plural) }}.</div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:30px"></th><th style="width:90px">Logótipo</th><th>Nome</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody class="a-sortable" data-sortable-url="{{ route('admin.organizations.sort', $type) }}">
                @foreach ($organizations as $org)
                    <tr data-id="{{ $org->id }}">
                        <td><i class="fas fa-grip-vertical a-drag" title="Arrastar para ordenar"></i></td>
                        <td>@if ($org->logo)<img src="{{ $org->logo->url('thumb') }}" alt="" class="a-thumb" style="object-fit:contain;background:#fff;border:1px solid #eee" draggable="false">@else<span class="a-badge a-badge--draft">{{ $org->monogram() }}</span>@endif</td>
                        <td data-label="Nome"><a href="{{ route('admin.organizations.edit', $org) }}" class="a-title">{{ $org->name }}</a>
                            <div class="small text-muted">{{ $org->region }}</div></td>
                        <td data-label="Estado">
                            <x-admin.status :status="$org->is_published" />
                            @if ($org->is_featured)<span class="a-badge a-badge--featured">Homepage</span>@endif
                        </td>
                        <td><div class="a-actions">
                            <a href="{{ route('admin.organizations.edit', $org) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                            <x-admin.delete :action="route('admin.organizations.destroy', $org)" confirm="Eliminar «{{ $org->name }}»?" />
                        </div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
