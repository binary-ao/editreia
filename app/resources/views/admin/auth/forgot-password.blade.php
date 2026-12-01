@extends('admin.layouts.auth')

@section('title', 'Recuperar password')

@section('content')
<h2 class="h3 mb-1">Recuperar password</h2>
<p class="text-muted mb-4">Indique o e-mail da sua conta. Enviaremos uma ligação para definir uma nova password.</p>

@if (session('status'))
    <div class="alert alert-success py-2" role="status">{{ session('status') }}</div>
@endif

<form method="post" action="{{ route('admin.password.email') }}" novalidate>
    @csrf
    <div class="mb-4">
        <label class="form-label" for="email">E-mail</label>
        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-primary btn-lg w-100">Enviar ligação</button>
    <p class="mt-3 mb-0"><a href="{{ route('admin.login') }}">Voltar ao início de sessão</a></p>
</form>
@endsection
