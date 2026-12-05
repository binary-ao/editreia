@extends('site.layouts.app')

@php
    $link = fn (?string $value, string $fallback) => $value ? (str_starts_with($value, 'http') ? $value : url($value)) : $fallback;
    // *texto* no título é destacado a amarelo.
    $heroTitle = preg_replace('/\*(.+?)\*/', '<span class="hl">$1</span>', e(setting('home.hero_title', setting('company.name'))));
@endphp

@section('content')

{{-- 1. Hero ----------------------------------------------------------- --}}
<section class="ed-hero" aria-labelledby="hero-title">
    <div class="ed-hero__media" aria-hidden="true">
        <x-img :media="$heroImage" size="original" alt="" :lazy="false" />
    </div>
    <div class="ed-hero__grid" aria-hidden="true"></div>
    <div class="container ed-hero__inner">
        <div class="row">
            <div class="col-xl-8 col-lg-10">
                @if (setting('home.hero_eyebrow'))
                    <span class="ed-eyebrow ed-hero__eyebrow">{{ setting('home.hero_eyebrow') }}</span>
                @endif
                <h1 id="hero-title" class="ed-hero__title">{!! $heroTitle !!}</h1>
                @if (setting('home.hero_subtitle'))
                    <p class="ed-hero__text">{{ setting('home.hero_subtitle') }}</p>
                @endif
                <div class="ed-hero__actions">
                    @if (setting('home.cta_primary_label'))
                        <a href="{{ $link(setting('home.cta_primary_url'), route('projects.index')) }}" class="btn btn-two">
                            {{ setting('home.cta_primary_label') }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if (setting('home.cta_secondary_label'))
                        <a href="{{ $link(setting('home.cta_secondary_url'), route('contact')) }}" class="btn btn-ed-outline-light">
                            {{ setting('home.cta_secondary_label') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Credenciais (alvarás) — dados verificados nos documentos --}}
@if ($credentials->isNotEmpty())
    <div class="ed-credbar">
        <div class="container">
            <div class="ed-credbar__inner" data-aos="fade-up">
                @foreach ($credentials as $credential)
                    <div class="ed-credbar__item">
                        <span class="ed-credbar__icon" aria-hidden="true"><i class="{{ $credential->icon ?: 'fas fa-certificate' }}"></i></span>
                        <div>
                            <h2 class="h3">{{ $credential->title }}</h2>
                            <p>{{ $credential->subtitle }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

{{-- 2. Apresentação --------------------------------------------------- --}}
<section class="section-y" aria-labelledby="about-title">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="ed-about__media" data-aos="fade-right">
                    <x-img :media="$aboutImage" size="medium" :alt="$aboutImage?->altText('Equipa EDITREIA em obra')" sizes="(min-width: 992px) 50vw, 100vw" />
                    @if (setting('company.slogan'))
                        <div class="ed-about__stamp">
                            <strong>{{ setting('company.slogan') }}</strong>
                            <span>{{ setting('company.name') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ed-eyebrow">Quem somos</span>
                <h2 id="about-title" class="ed-section-title">{{ setting('home.about_title', 'Sobre a EDITREIA') }}</h2>
                @if (setting('home.about_text'))
                    <p class="ed-section-lead">{{ setting('home.about_text') }}</p>
                @endif
                @if ($mission || $vision)
                    <div class="ed-mv">
                        @if ($mission)
                            <div class="ed-mv__item"><h3>Missão</h3><p>{{ $mission->excerpt }}</p></div>
                        @endif
                        @if ($vision)
                            <div class="ed-mv__item"><h3>Visão</h3><p>{{ $vision->excerpt }}</p></div>
                        @endif
                    </div>
                @endif
                <a href="{{ route('company') }}" class="btn btn-two">Conhecer a empresa <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- 3. Indicadores (só com dados confirmados e publicados no CMS) ------ --}}
@if ($stats->isNotEmpty())
    <section class="section-y-sm bg-dark-petrol bg-grid on-dark" aria-label="Indicadores">
        <div class="container">
            <div class="ed-stats">
                @foreach ($stats as $stat)
                    <div class="ed-stat" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="ed-stat__value">{{ $stat->value }}@if ($stat->subtitle)<small>{{ $stat->subtitle }}</small>@endif</div>
                        <div class="ed-stat__label">{{ $stat->title }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 4. Áreas de actuação ---------------------------------------------- --}}
@if ($areas->isNotEmpty())
    <section class="section-y bg-surface bg-grid" aria-labelledby="areas-title">
        <div class="container">
            <div class="ed-head-row">
                <div>
                    <span class="ed-eyebrow">Áreas de actuação</span>
                    <h2 id="areas-title" class="ed-section-title">Engenharia e construção<br class="d-none d-md-block"> de ponta a ponta</h2>
                </div>
                <a href="{{ route('services.index') }}" class="link-arrow">Todos os serviços <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="ed-areas">
                @foreach ($areas as $area)
                    <div class="ed-area" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <span class="ed-area__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="ed-area__icon" aria-hidden="true"><i class="{{ $area->icon ?: 'fas fa-hard-hat' }}"></i></div>
                        <h3>{{ $area->title }}</h3>
                        @if ($area->body)<p>{{ $area->body }}</p>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 5. Serviços em destaque ------------------------------------------- --}}
@if ($services->isNotEmpty())
    <section class="section-y" aria-labelledby="services-title">
        <div class="container">
            <div class="text-center mb-60">
                <span class="ed-eyebrow">Serviços</span>
                <h2 id="services-title" class="ed-section-title">{{ setting('home.services_title', 'O que fazemos') }}</h2>
            </div>
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <x-service-card :service="$service" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 6. Projectos em destaque ------------------------------------------ --}}
@if ($projects->isNotEmpty())
    <section class="section-y bg-surface" aria-labelledby="projects-title">
        <div class="container">
            <div class="ed-head-row">
                <div>
                    <span class="ed-eyebrow">Portfólio</span>
                    <h2 id="projects-title" class="ed-section-title">{{ setting('home.projects_title', 'Projectos realizados') }}</h2>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    @if ($projects->count() > 3)
                        <div class="project__nav d-none d-md-flex gap-2">
                            <button class="project-button-prev btn btn-ed-outline btn-ed-sm" type="button" aria-label="Anterior"><i class="fas fa-arrow-left"></i></button>
                            <button class="project-button-next btn btn-ed-outline btn-ed-sm" type="button" aria-label="Seguinte"><i class="fas fa-arrow-right"></i></button>
                        </div>
                    @endif
                    <a href="{{ route('projects.index') }}" class="link-arrow">Ver todos <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="swiper ed-projects-swiper">
                <div class="swiper-wrapper">
                    @foreach ($projects as $project)
                        <div class="swiper-slide h-auto"><x-project-card :project="$project" /></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

{{-- 7. Diferenciais --------------------------------------------------- --}}
@if ($differentials->isNotEmpty())
    <section class="section-y bg-dark-petrol bg-grid on-dark" aria-labelledby="diff-title">
        <div class="container">
            <div class="row gy-5 align-items-stretch">
                <div class="col-lg-6">
                    <span class="ed-eyebrow">Porquê a EDITREIA</span>
                    <h2 id="diff-title" class="ed-section-title">Diferenciais competitivos</h2>
                    @foreach ($differentials as $diff)
                        <div class="ed-diff" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <span class="ed-diff__icon" aria-hidden="true"><i class="{{ $diff->icon ?: 'fas fa-check' }}"></i></span>
                            <div>
                                <h3>{{ $diff->title }}</h3>
                                @if ($diff->body)<p>{{ $diff->body }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($differentialsImage)
                    <div class="col-lg-6">
                        <div class="ed-diff-media" data-aos="fade-left">
                            <x-img :media="$differentialsImage" size="medium" :alt="$differentialsImage->altText('Equipa EDITREIA em obra')" sizes="(min-width: 992px) 50vw, 100vw" />
                            @if (setting('home.quote'))
                                <div class="ed-diff-media__quote">«{{ setting('home.quote') }}»</div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

{{-- 8. Como trabalhamos ----------------------------------------------- --}}
@if ($process->isNotEmpty())
    <section class="section-y" aria-labelledby="process-title">
        <div class="container">
            <div class="text-center mb-60">
                <span class="ed-eyebrow">Como trabalhamos</span>
                <h2 id="process-title" class="ed-section-title">Do primeiro contacto à entrega</h2>
            </div>
            <div class="ed-steps">
                @foreach ($process as $step)
                    <div class="ed-step" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                        <span class="ed-step__num" aria-hidden="true"><span>{{ $loop->iteration }}</span></span>
                        <h3>{{ $step->title }}</h3>
                        @if ($step->body)<p>{{ $step->body }}</p>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 9. Clientes e parceiros ------------------------------------------- --}}
@if ($organizations->isNotEmpty())
    <section class="section-y bg-surface" aria-labelledby="clients-title">
        <div class="container">
            <div class="ed-head-row">
                <div>
                    <span class="ed-eyebrow">Confiança institucional</span>
                    <h2 id="clients-title" class="ed-section-title">{{ setting('home.clients_title', 'Clientes e parceiros') }}</h2>
                </div>
                <a href="{{ route('clients') }}" class="link-arrow">Ver todos <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="ed-logos">
                @foreach ($organizations as $org)
                    <x-org-card :org="$org" />
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Últimas notícias (só com notícias publicadas) --}}
@if ($news->isNotEmpty())
    <section class="section-y" aria-labelledby="news-title">
        <div class="container">
            <div class="ed-head-row">
                <div>
                    <span class="ed-eyebrow">Comunicação</span>
                    <h2 id="news-title" class="ed-section-title">{{ setting('home.news_title', 'Últimas notícias') }}</h2>
                </div>
                <a href="{{ route('news.index') }}" class="link-arrow">Todas as notícias <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($news as $post)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}"><x-news-card :post="$post" /></div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- 10. Chamada à acção ----------------------------------------------- --}}
<section class="ed-cta" aria-labelledby="cta-title">
    @if ($ctaImage)
        <div class="ed-cta__media" aria-hidden="true"><x-img :media="$ctaImage" size="medium" alt="" /></div>
    @endif
    <div class="container ed-cta__inner">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8">
                <h2 id="cta-title">{{ setting('home.cta_title', 'Tem um projecto em mente?') }}</h2>
                @if (setting('home.cta_text'))<p>{{ setting('home.cta_text') }}</p>@endif
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact', ['tipo' => 'orcamento']) }}#formulario" class="btn btn-light-ed">Solicitar proposta <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- 11. Contactos resumidos ------------------------------------------- --}}
@if ($showContact && (setting('contact.phone') || setting('contact.email') || setting('contact.address')))
    <section class="section-y-sm" aria-label="Contactos">
        <div class="container">
            <div class="ed-contact-strip">
                @if (setting('contact.address'))
                    <div class="ed-contact-item">
                        <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                        <div><h3>Morada</h3><p>{{ setting('contact.address') }}</p></div>
                    </div>
                @endif
                @if (setting('contact.phone'))
                    <div class="ed-contact-item">
                        <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-phone-alt"></i></span>
                        <div><h3>Telefone</h3><a href="tel:{{ phone_href(setting('contact.phone')) }}">{{ setting('contact.phone') }}</a></div>
                    </div>
                @endif
                @if (setting('contact.email'))
                    <div class="ed-contact-item">
                        <span class="ed-contact-item__icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                        <div><h3>E-mail</h3><a href="mailto:{{ setting('contact.email') }}">{{ setting('contact.email') }}</a></div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

@endsection
