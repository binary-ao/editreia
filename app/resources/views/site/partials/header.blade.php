@php
    $logo = setting_media('branding.logo');
    $phone = setting('contact.phone');
    $email = setting('contact.email');
    $social = app(\App\Support\Settings::class)->socialLinks();
    $serviceChildren = collect([['label' => 'Todos os serviços', 'url' => route('services.index'), 'active' => request()->routeIs('services.index')]])
        ->merge(($navServices ?? collect())->map(fn ($s) => [
            'label' => $s->title, 'url' => route('services.show', $s->slug), 'active' => request()->is('servicos/'.$s->slug),
        ]))->all();
    $nav = [
        ['label' => 'Início', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Empresa', 'url' => route('company'), 'active' => request()->routeIs('company')],
        ['label' => 'Serviços', 'url' => route('services.index'), 'active' => request()->routeIs('services.*'), 'children' => $serviceChildren],
        ['label' => 'Projectos', 'url' => route('projects.index'), 'active' => request()->routeIs('projects.*')],
        ['label' => 'Clientes e Parceiros', 'url' => route('clients'), 'active' => request()->routeIs('clients')],
        ['label' => 'Comunicação', 'url' => route('news.index'), 'active' => request()->routeIs('news.*', 'gallery', 'contact'), 'children' => [
            ['label' => 'Notícias', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
            ['label' => 'Galeria', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
            ['label' => 'Contactos', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
        ]],
    ];
@endphp
<header>
    @if ($phone || $email || $social)
        <div class="tg-header__top d-none d-md-block">
            <div class="container custom-container">
                <div class="ed-topbar">
                    <ul class="ed-topbar__info">
                        @if ($phone)
                            <li><a href="tel:{{ phone_href($phone) }}"><i class="fas fa-phone-alt" aria-hidden="true"></i>{{ $phone }}</a></li>
                        @endif
                        @if ($email)
                            <li><a href="mailto:{{ $email }}"><i class="fas fa-envelope" aria-hidden="true"></i>{{ $email }}</a></li>
                        @endif
                        @if (setting('contact.hours'))
                            <li><i class="far fa-clock" aria-hidden="true"></i>{{ setting('contact.hours') }}</li>
                        @endif
                    </ul>
                    @if ($social)
                        <ul class="ed-topbar__social">
                            @foreach ($social as $item)
                                <li><a href="{{ $item['url'] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($item['key']) }}"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div id="header-fixed-height"></div>
    <div id="sticky-header" class="tg-header__area">
        <div class="container custom-container">
            <div class="tgmenu__wrap">
                <nav class="tgmenu__nav" aria-label="Menu principal">
                    <div class="logo">
                        <a href="{{ route('home') }}" aria-label="{{ setting('company.name', 'EDITREIA') }} — página inicial">
                            @if ($logo)
                                <img src="{{ $logo->url() }}" alt="{{ setting('company.name', 'EDITREIA') }}" width="231" height="52">
                            @else
                                <img src="{{ asset('assets/img/logo-editreia.png') }}" alt="{{ setting('company.name', 'EDITREIA') }}" width="231" height="52">
                            @endif
                        </a>
                    </div>
                    <div class="tgmenu__navbar-wrap tgmenu__main-menu d-none d-xl-flex">
                        <ul class="navigation">
                            @foreach ($nav as $item)
                                @php $hasChildren = ! empty($item['children']); @endphp
                                <li class="{{ $item['active'] ? 'active' : '' }} {{ $hasChildren ? 'menu-item-has-children' : '' }}">
                                    <a href="{{ $item['url'] }}" @if ($item['active'] && ! $hasChildren) aria-current="page" @endif>{{ $item['label'] }}</a>
                                    @if ($hasChildren)
                                        <ul class="sub-menu">
                                            @foreach ($item['children'] as $child)
                                                <li class="{{ $child['active'] ? 'active' : '' }}"><a href="{{ $child['url'] }}" @if ($child['active']) aria-current="page" @endif>{{ $child['label'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="tgmenu__action d-none d-md-block">
                        <ul class="list-wrap">
                            <li class="header-btn">
                                <a href="{{ route('contact', ['tipo' => 'orcamento']) }}#formulario" class="btn btn-two">Pedir proposta</a>
                            </li>
                        </ul>
                    </div>
                    <div class="mobile-nav-toggler" role="button" tabindex="0" aria-label="Abrir menu" aria-expanded="false">
                        <i class="tg-flaticon-menu-1" aria-hidden="true"></i>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    {{-- Menu mobile: o conteúdo do menu é clonado por JavaScript (comportamento do template) --}}
    <div class="tgmobile__menu">
        <nav class="tgmobile__menu-box" aria-label="Menu móvel">
            <div class="close-btn" role="button" tabindex="0" aria-label="Fechar menu"><i class="tg-flaticon-close-1" aria-hidden="true"></i></div>
            <div class="nav-logo">
                <a href="{{ route('home') }}"><img src="{{ $logo ? $logo->url() : asset('assets/img/logo-editreia.png') }}" alt="{{ setting('company.name', 'EDITREIA') }}"></a>
            </div>
            <div class="tgmobile__menu-outer"></div>
            <ul class="ed-mobile-contacts">
                @if ($phone)<li><a href="tel:{{ phone_href($phone) }}"><i class="fas fa-phone-alt"></i>{{ $phone }}</a></li>@endif
                @if ($email)<li><a href="mailto:{{ $email }}"><i class="fas fa-envelope"></i>{{ $email }}</a></li>@endif
                <li class="mt-3"><a href="{{ route('contact', ['tipo' => 'orcamento']) }}#formulario" class="btn btn-two w-100 justify-content-center">Pedir proposta</a></li>
            </ul>
            @if ($social)
                <div class="social-links">
                    <ul class="list-wrap">
                        @foreach ($social as $item)
                            <li><a href="{{ $item['url'] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($item['key']) }}"><i class="{{ $item['icon'] }}"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </nav>
    </div>
    <div class="tgmobile__menu-backdrop"></div>
</header>
