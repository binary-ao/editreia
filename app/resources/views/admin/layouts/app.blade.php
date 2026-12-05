<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Painel') · CMS EDITREIA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}">
</head>
<body>
@php
    $user = auth()->user();
    $is = fn (...$patterns) => request()->routeIs(...$patterns) ? 'active' : '';
@endphp

<aside class="a-sidebar" aria-label="Menu do painel">
    <div class="a-brand">
        <img src="{{ asset('assets/img/logo-editreia-claro.png') }}" alt="EDITREIA">
        <span>CMS</span>
    </div>
    <nav class="a-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ $is('admin.dashboard') }}"><i class="fas fa-th-large"></i>Painel</a>

        @can('manage-content')
            <div class="a-nav__label">Conteúdos</div>
            <a href="{{ route('admin.homepage.edit') }}" class="{{ $is('admin.homepage.*') }}"><i class="fas fa-home"></i>Homepage</a>
            <a href="{{ route('admin.projects.index') }}" class="{{ $is('admin.projects.*') }}"><i class="fas fa-building"></i>Projectos</a>
            <a href="{{ route('admin.services.index') }}" class="{{ $is('admin.services.*') }}"><i class="fas fa-hard-hat"></i>Serviços</a>
            <a href="{{ route('admin.news.index') }}" class="{{ $is('admin.news.*') }}"><i class="far fa-newspaper"></i>Notícias</a>
            <a href="{{ route('admin.organizations.index', 'clientes') }}" class="{{ request()->is('admin/organizacoes/clientes*') || (request()->routeIs('admin.organizations.edit') && request()->route('organization')?->type?->value === 'client') ? 'active' : '' }}"><i class="fas fa-landmark"></i>Clientes</a>
            <a href="{{ route('admin.organizations.index', 'parceiros') }}" class="{{ request()->is('admin/organizacoes/parceiros*') || (request()->routeIs('admin.organizations.edit') && request()->route('organization')?->type?->value === 'partner') ? 'active' : '' }}"><i class="fas fa-handshake"></i>Parceiros</a>
            <a href="{{ route('admin.gallery.index') }}" class="{{ $is('admin.gallery.*') }}"><i class="far fa-images"></i>Galeria</a>
            <a href="{{ route('admin.pages.index') }}" class="{{ $is('admin.pages.*') }}"><i class="far fa-file-alt"></i>Páginas</a>
            <a href="{{ route('admin.blocks.index') }}" class="{{ $is('admin.blocks.*') }}"><i class="fas fa-layer-group"></i>Blocos institucionais</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ $is('admin.categories.*') }}"><i class="fas fa-tags"></i>Categorias</a>
            <a href="{{ route('admin.media.index') }}" class="{{ $is('admin.media.*') }}"><i class="fas fa-photo-video"></i>Biblioteca de media</a>
        @endcan

        @can('manage-messages')
            <div class="a-nav__label">Comunicação</div>
            <a href="{{ route('admin.messages.index') }}" class="{{ $is('admin.messages.*') }}">
                <i class="fas fa-inbox"></i>Mensagens
                @if ($unreadMessages > 0)<span class="badge rounded-pill">{{ $unreadMessages }}</span>@endif
            </a>
        @endcan

        @if ($user->can('manage-settings') || $user->can('manage-users'))
            <div class="a-nav__label">Administração</div>
            @can('manage-settings')
                <a href="{{ route('admin.settings.edit', 'geral') }}" class="{{ $is('admin.settings.*') }}"><i class="fas fa-cog"></i>Configurações</a>
            @endcan
            @can('manage-users')
                <a href="{{ route('admin.users.index') }}" class="{{ $is('admin.users.*') }}"><i class="fas fa-users"></i>Utilizadores</a>
            @endcan
        @endif

        <div class="a-nav__label">Website</div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i>Ver website</a>
    </nav>
</aside>
<div class="a-backdrop" data-nav-toggle></div>

<div class="a-main">
    <header class="a-topbar">
        <button class="a-toggle" type="button" data-nav-toggle aria-label="Abrir menu"><i class="fas fa-bars"></i></button>
        <div class="a-topbar__spacer"></div>
        <a href="{{ route('admin.profile.edit') }}" class="a-user text-reset" title="O meu perfil">
            <span class="a-avatar" aria-hidden="true">{{ $user->initials() }}</span>
            <span class="a-user__name">
                <strong class="d-block lh-1">{{ $user->name }}</strong>
                <small class="text-muted">{{ $user->role->label() }}</small>
            </span>
        </a>
        <form method="post" action="{{ route('admin.logout') }}" data-no-lock>
            @csrf
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="fas fa-sign-out-alt"></i><span class="d-none d-sm-inline ms-1">Sair</span></button>
        </form>
    </header>

    <main class="a-content">
        <div class="a-pagehead">
            <div>
                <ol class="a-breadcrumb" aria-label="Navegação estrutural">
                    <li><a href="{{ route('admin.dashboard') }}">Painel</a></li>
                    @yield('breadcrumbs')
                </ol>
                <h1>@yield('title')</h1>
            </div>
            <div class="d-flex gap-2 flex-wrap">@yield('actions')</div>
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex gap-2 align-items-start" role="status"><i class="fas fa-check-circle mt-1"></i><div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert"><i class="fas fa-exclamation-circle mt-1"></i><div>{{ session('error') }}</div></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong><i class="fas fa-exclamation-triangle me-1"></i> Corrija os seguintes erros:</strong>
                <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
    <footer class="a-footer">CMS EDITREIA · {{ date('Y') }}</footer>
</div>

{{-- Confirmação de operações destrutivas --}}
<div class="modal fade" id="a-confirm" tabindex="-1" aria-labelledby="a-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-5" id="a-confirm-title">Confirmar operação</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body"><p id="a-confirm-text" class="mb-0"></p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="a-confirm-ok">Confirmar</button>
            </div>
        </div>
    </div>
</div>

{{-- Selector de imagens --}}
<div class="modal fade" id="a-media-picker" tabindex="-1" aria-labelledby="a-media-picker-title" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-5" id="a-media-picker-title">Seleccionar imagem</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button></div>
            <div class="modal-body" id="a-media-picker-body"></div>
        </div>
    </div>
</div>

<div id="a-toasts" class="position-fixed bottom-0 end-0 p-3" style="z-index:1090"></div>

<script src="{{ asset('assets/renova/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/admin.js') }}?v={{ filemtime(public_path('assets/js/admin.js')) }}"></script>
@stack('scripts')
</body>
</html>
