<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · CMS EDITREIA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}">
</head>
<body>
<div class="a-auth">
    <div class="a-auth__side">
        <img src="{{ asset('assets/img/logo-editreia-claro.png') }}" alt="EDITREIA" style="height:46px;width:auto">
        <div>
            <h1>Gestão de conteúdos</h1>
            <p class="mt-3">Projectos, serviços, galeria, páginas e mensagens do website da EDITREIA, num único painel.</p>
        </div>
        <p class="small mb-0">Área reservada. O acesso é registado.</p>
    </div>
    <div class="a-auth__form">
        <div class="a-auth__box">
            <img src="{{ asset('assets/img/logo-editreia.png') }}" alt="EDITREIA" class="d-lg-none mb-4" style="height:40px;width:auto">
            @yield('content')
            <p class="small text-muted mt-4 mb-0"><a href="{{ route('home') }}"><i class="fas fa-arrow-left me-1"></i>Voltar ao website</a></p>
        </div>
    </div>
</div>
<script>
    document.addEventListener('submit', function (e) { setTimeout(function () { e.target.querySelectorAll('button[type=submit]').forEach(function (b) { b.disabled = true; }); }, 0); });
</script>
</body>
</html>
