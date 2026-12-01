<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :seo="$seo ?? null" />

    @php($favicon = setting_media('branding.favicon'))
    @if ($favicon)
        <link rel="icon" href="{{ $favicon->url('thumb') }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" href="{{ asset('favicon-32.png') }}" sizes="32x32">
    @endif
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0b2e33">

    <link rel="preload" href="{{ asset('assets/fonts/saira-semi-condensed-latin-700-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="{{ asset('assets/renova/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/fontello.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/default-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/renova/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/editreia.css') }}?v={{ filemtime(public_path('assets/css/editreia.css')) }}">

    @include('site.partials.jsonld-organization')
    @stack('jsonld')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#conteudo">Saltar para o conteúdo</a>

    <button class="scroll__top scroll-to-target" type="button" aria-label="Voltar ao topo">
        <i class="renova-up-arrow" aria-hidden="true"></i>
    </button>

    @include('site.partials.header')

    <main id="conteudo" class="main-area fix">
        @yield('content')
    </main>

    @include('site.partials.footer')

    @if (setting('contact.whatsapp'))
        <a class="ed-whatsapp" href="https://wa.me/{{ ltrim(phone_href(setting('contact.whatsapp')), '+') }}" target="_blank" rel="noopener" aria-label="Falar connosco por WhatsApp">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
        </a>
    @endif

    <script src="{{ asset('assets/renova/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/renova/js/bootstrap.min.js') }}" defer></script>
    <script src="{{ asset('assets/renova/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/renova/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/renova/js/aos.js') }}"></script>
    <script src="{{ asset('assets/js/site.js') }}?v={{ filemtime(public_path('assets/js/site.js')) }}"></script>
    @stack('scripts')
</body>
</html>
