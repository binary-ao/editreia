@extends('admin.layouts.app')

@php($editing = $user->exists)
@section('title', $editing ? 'Editar utilizador' : 'Novo utilizador')
@section('breadcrumbs')<li><a href="{{ route('admin.users.index') }}">Utilizadores</a></li><li>{{ $editing ? $user->name : 'Novo' }}</li>@endsection

@section('content')
<div class="a-card" style="max-width:760px">
    <div class="a-card__body">
        <form method="post" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" novalidate autocomplete="off">
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="row">
                <div class="col-md-6"><x-admin.input name="name" label="Nome" :value="$user->name" required maxlength="120" /></div>
                <div class="col-md-6"><x-admin.input name="email" label="E-mail" type="email" :value="$user->email" required maxlength="150" /></div>
                <div class="col-md-6"><x-admin.select name="role" label="Perfil" :options="\App\Enums\Role::options()" :value="$user->role" required /></div>
                <div class="col-md-6 pt-md-4"><x-admin.switch name="is_active" label="Conta activa" :checked="$user->is_active" help="Uma conta desactivada não consegue iniciar sessão." /></div>
            </div>
            <div class="a-section-title">{{ $editing ? 'Alterar password (opcional)' : 'Password' }}</div>
            <div class="row">
                <div class="col-md-6"><x-admin.input name="password" label="Password" type="password" :required="! $editing" autocomplete="new-password" help="Mínimo 10 caracteres, com letras e números." /></div>
                <div class="col-md-6"><x-admin.input name="password_confirmation" label="Confirmar password" type="password" :required="! $editing" autocomplete="new-password" /></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancelar</a>
        </form>
    </div>
</div>
@endsection
