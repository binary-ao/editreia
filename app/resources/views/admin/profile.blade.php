@extends('admin.layouts.app')

@section('title', 'O meu perfil')
@section('breadcrumbs')<li>Perfil</li>@endsection

@section('content')
<div class="a-card" style="max-width:760px">
    <div class="a-card__body">
        <form method="post" action="{{ route('admin.profile.update') }}" novalidate>
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6"><x-admin.input name="name" label="Nome" :value="$user->name" required maxlength="120" /></div>
                <div class="col-md-6"><x-admin.input name="email" label="E-mail" type="email" :value="$user->email" required maxlength="150" /></div>
            </div>
            <p class="small text-muted">Perfil: <strong>{{ $user->role->label() }}</strong> · Último acesso: {{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}</p>
            <div class="a-section-title">Alterar password</div>
            <x-admin.input name="current_password" label="Password actual" type="password" autocomplete="current-password" />
            <div class="row">
                <div class="col-md-6"><x-admin.input name="password" label="Nova password" type="password" autocomplete="new-password" help="Mínimo 10 caracteres, com letras e números." /></div>
                <div class="col-md-6"><x-admin.input name="password_confirmation" label="Confirmar nova password" type="password" autocomplete="new-password" /></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i>Guardar</button>
        </form>
    </div>
</div>
@endsection
