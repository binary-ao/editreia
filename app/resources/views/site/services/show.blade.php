@extends('site.layouts.app')

@section('content')
<x-page-header :title="$service->title" :lead="$service->excerpt" :image="$service->image" :crumbs="['Serviços' => route('services.index'), $service->title => null]" />

<section class="section-y">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-8">
                @if ($service->image)
                    <figure class="ed-detail-cover">
                        <x-img :media="$service->image" size="medium" :alt="$service->image->altText($service->title)" :lazy="false" sizes="(min-width: 992px) 66vw, 100vw" />
                    </figure>
                @endif

                <div class="prose">{!! $service->body !!}</div>

                @if ($service->highlightList())
                    <h2 class="ed-block-title">O que inclui</h2>
                    <ul class="ed-checklist">
                        @foreach ($service->highlightList() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <aside class="col-lg-4" aria-label="Outros serviços">
                <div class="ed-sidebar-card">
                    <h2>Serviços</h2>
                    <ul class="ed-service-nav">
                        @foreach ($others as $other)
                            <li><a href="{{ route('services.show', $other->slug) }}" class="{{ $other->id === $service->id ? 'active' : '' }}" @if ($other->id === $service->id) aria-current="page" @endif>{{ $other->title }} <i class="fas fa-angle-right" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="ed-sidebar-card ed-sidebar-cta">
                    <h2>Precisa deste serviço?</h2>
                    <p>Fale connosco e receba uma proposta adequada ao seu projecto.</p>
                    <a href="{{ route('contact', ['tipo' => 'orcamento', 'servico' => $service->id]) }}#formulario" class="btn">Pedir proposta</a>
                </div>
            </aside>
        </div>
    </div>
</section>

@if ($projects->isNotEmpty())
    <section class="section-y bg-surface" aria-labelledby="service-projects">
        <div class="container">
            <div class="ed-head-row">
                <h2 id="service-projects" class="ed-section-title">Projectos relacionados</h2>
                <a href="{{ route('projects.index') }}" class="link-arrow">Ver portfólio <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($projects as $project)
                    <div class="col-lg-4 col-md-6"><x-project-card :project="$project" /></div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('site.partials.cta', ['ctaService' => $service->id])
@endsection

@push('jsonld')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $service->title,
    'description' => $seo->metaDescription(),
    'url' => route('services.show', $service->slug),
    'areaServed' => ['@type' => 'Country', 'name' => 'Angola'],
    'provider' => ['@type' => 'GeneralContractor', 'name' => setting('company.name', 'EDITREIA'), 'url' => route('home')],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
