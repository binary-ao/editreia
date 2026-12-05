@php
    $logoLight = setting_media('branding.logo_light');
    $social = app(\App\Support\Settings::class)->socialLinks();
    $privacy = \App\Models\Page::published()->where('slug', 'politica-de-privacidade')->value('slug');
@endphp
<footer class="ed-footer">
    <div class="bg-grid-overlay" aria-hidden="true"></div>
    <div class="ed-footer__top">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4 col-md-6">
                    <div class="ed-footer__logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ $logoLight ? $logoLight->url() : asset('assets/img/logo-editreia-claro.png') }}" alt="{{ setting('company.name', 'EDITREIA') }}" width="231" height="52" loading="lazy">
                        </a>
                    </div>
                    @if (setting('company.short_description'))
                        <p>{{ setting('company.short_description') }}</p>
                    @endif
                    @if ($social)
                        <div class="ed-footer__social">
                            @foreach ($social as $item)
                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($item['key']) }}"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h2>Empresa</h2>
                    <ul>
                        <li><a href="{{ route('company') }}">Quem somos</a></li>
                        <li><a href="{{ route('projects.index') }}">Projectos</a></li>
                        <li><a href="{{ route('clients') }}">Clientes e parceiros</a></li>
                        <li><a href="{{ route('news.index') }}">Notícias</a></li>
                        <li><a href="{{ route('gallery') }}">Galeria</a></li>
                        <li><a href="{{ route('contact') }}">Contactos</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <h2>Serviços</h2>
                    <ul>
                        @forelse (($navServices ?? collect())->take(6) as $service)
                            <li><a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a></li>
                        @empty
                            <li><a href="{{ route('services.index') }}">Ver serviços</a></li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h2>Contactos</h2>
                    <ul class="ed-footer__contact">
                        @if (setting('contact.address'))
                            <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>{!! nl2br(e(setting('contact.address'))) !!}</span></li>
                        @endif
                        @if (setting('contact.phone'))
                            <li><i class="fas fa-phone-alt" aria-hidden="true"></i><a href="tel:{{ phone_href(setting('contact.phone')) }}">{{ setting('contact.phone') }}</a></li>
                        @endif
                        @if (setting('contact.phone_secondary'))
                            <li><i class="fas fa-mobile-alt" aria-hidden="true"></i><a href="tel:{{ phone_href(setting('contact.phone_secondary')) }}">{{ setting('contact.phone_secondary') }}</a></li>
                        @endif
                        @if (setting('contact.email'))
                            <li><i class="fas fa-envelope" aria-hidden="true"></i><a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></li>
                        @endif
                        @if (setting('contact.hours'))
                            <li><i class="far fa-clock" aria-hidden="true"></i><span>{{ setting('contact.hours') }}</span></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="ed-footer__bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <p>
                        © {{ date('Y') }} {{ setting('company.legal_name', setting('company.name', 'EDITREIA')) }}.
                        @if (setting('company.nif')) NIF {{ setting('company.nif') }}. @endif
                        Todos os direitos reservados.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="ed-footer__legal">
                        @if ($privacy)
                            <a href="{{ route('pages.show', $privacy) }}">Política de privacidade</a>
                        @endif
                        <a href="{{ route('sitemap') }}">Mapa do site</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
