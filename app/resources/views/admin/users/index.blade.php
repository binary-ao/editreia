@extends('admin.layouts.app')

@section('title', 'Utilizadores')
@section('breadcrumbs')<li>Utilizadores</li>@endsection
@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Novo utilizador</a>
@endsection

@section('content')
<div class="a-card">
    <table class="table a-table a-table-responsive-stack">
        <thead><tr><th>Nome</th><th>Perfil</th><th>Estado</th><th>Último acesso</th><th class="text-end">Acções</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td data-label="Nome"><span class="a-title">{{ $user->name }}</span>@if ($user->id === auth()->id()) <small class="text-muted">(você)</small>@endif<div class="small text-muted">{{ $user->email }}</div></td>
                <td data-label="Perfil"><span class="a-badge {{ $user->isAdmin() ? 'a-badge--featured' : 'a-badge--info' }}">{{ $user->role->label() }}</span></td>
                <td data-label="Estado">@if ($user->is_active)<span class="a-badge a-badge--published">Activo</span>@else<span class="a-badge a-badge--danger">Desactivado</span>@endif</td>
                <td data-label="Último acesso" class="small text-muted">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</td>
                <td><div class="a-actions">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                    @if ($user->id !== auth()->id())
                        <x-admin.delete :action="route('admin.users.destroy', $user)" confirm="Eliminar o utilizador {{ $user->email }}? Em alternativa pode desactivá-lo." />
                    @endif
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="small text-muted mt-2">
    <strong>Administrador:</strong> acesso total (utilizadores, configurações, mensagens). <strong>Editor:</strong> gere conteúdos (projectos, serviços, galeria, páginas, homepage, media).
</div>
@endsection
