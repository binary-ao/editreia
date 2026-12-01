@extends('admin.layouts.auth')

@section('title', 'Iniciar sessão')

@section('content')
<h2 class="h3 mb-1">Iniciar sessão</h2>
<p class="text-muted mb-4">Introduza as suas credenciais de acesso ao painel.</p>

@if (session('status'))
    <div class="alert alert-success py-2" role="status">{{ session('status') }}</div>
@endif

<form method="post" action="{{ route('admin.login.store') }}" novalidate>
    @csrf
    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label class="form-label" for="password">Password</label>
            <a href="{{ route('admin.password.request') }}" class="small">Esqueceu-se?</a>
        </div>
        <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
        <label class="form-check-label" for="remember">Manter sessão iniciada neste dispositivo</label>
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-100">Entrar <i class="fas fa-arrow-right ms-1"></i></button>
</form>
@endsection
