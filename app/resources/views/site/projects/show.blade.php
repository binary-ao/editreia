@extends('site.layouts.app')

@section('content')
<x-page-header :title="$project->title" :lead="$project->excerpt" :image="$project->cover" :crumbs="['Projectos' => route('projects.index'), $project->title => null]" />

<section class="section-y">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-8">
                @if ($project->is_illustrative)
                    <div class="ed-notice" role="note">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <span>Algumas imagens desta página são ilustrativas ou renderizações do projecto e podem não corresponder à obra executada.</span>
                    </div>
                @endif

                @if ($project->cover)
                    <figure class="ed-detail-cover">
                        <x-img :media="$project->cover" size="medium" :alt="$project->cover->altText($project->title)" :lazy="false" sizes="(min-width: 992px) 66vw, 100vw" />
                    </figure>
                @endif

                @if ($project->description)
                    <h2 class="ed-block-title">Sobre o projecto</h2>
                    <div class="prose">{!! $project->description !!}</div>
                @endif

                @if ($project->challenge)
                    <h2 class="ed-block-title">O desafio</h2>
                    <div class="prose"><p>{!! nl2br(e($project->challenge)) !!}</p></div>
                @endif

                @if ($project->solution)
                    <h2 class="ed-block-title">A solução</h2>
                    <div class="prose"><p>{!! nl2br(e($project->solution)) !!}</p></div>
                @endif

                @if ($project->workList())
                    <h2 class="ed-block-title">Trabalhos executados</h2>
                    <ul class="ed-checklist">
                        @foreach ($project->workList() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($project->images->isNotEmpty())
                    <h2 class="ed-block-title">Galeria</h2>
                    <div class="ed-gallery js-gallery">
                        @foreach ($project->images as $image)
                            <a href="{{ $image->media->url() }}" class="ed-gallery__item popup-image" title="{{ $image->title ?: $project->title }}">
                                <x-img :media="$image->media" size="thumb" :alt="$image->media->altText($image->title ?: $project->title)" sizes="(min-width: 992px) 25vw, 50vw" />
                                @if ($image->media->is_placeholder)
                                    <span class="ed-demo-badge">Ilustrativa</span>
                                @endif
                                <span class="ed-gallery__zoom" aria-hidden="true"><i class="fas fa-search-plus"></i></span>
                                @if ($image->title)<span class="ed-gallery__cap">{{ $image->title }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="col-lg-4" aria-label="Ficha do projecto">
                <div class="ed-infobox">
                    <h2>Ficha do projecto</h2>
                    <dl>
                        @if ($project->publicClient())
                            <dt>Cliente</dt><dd>{{ $project->publicClient() }}</dd>
                        @endif
                        @if ($project->category)
                            <dt>Categoria</dt><dd>{{ $project->category->name }}</dd>
                        @endif
                        @if ($project->location)
                            <dt>Localização</dt><dd>{{ $project->location }}</dd>
                        @endif
                        @if ($project->project_status)
                            <dt>Estado</dt><dd>{{ $project->project_status->label() }}</dd>
                        @endif
                        @if ($project->dateLabel())
                            <dt>Data</dt><dd>{{ $project->dateLabel() }}</dd>
                        @endif
                        @if ($project->services->isNotEmpty())
                            <dt>Serviços</dt>
                            <dd>
                                @foreach ($project->services as $service)
                                    <a href="{{ route('services.show', $service->slug) }}" class="text-white text-decoration-underline">{{ $service->title }}</a>@if (! $loop->last), @endif
                                @endforeach
                            </dd>
                        @endif
                        @foreach ($project->technicalList() as $row)
                            <dt>{{ $row['label'] }}</dt><dd>{{ $row['value'] }}</dd>
                        @endforeach
                    </dl>
                    <a href="{{ route('contact', ['tipo' => 'orcamento']) }}#formulario" class="btn btn-light-ed">Pedir proposta semelhante</a>
                </div>
            </aside>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
    <section class="section-y bg-surface" aria-labelledby="related-title">
        <div class="container">
            <div class="ed-head-row">
                <h2 id="related-title" class="ed-section-title">Outros projectos</h2>
                <a href="{{ route('projects.index') }}" class="link-arrow">Ver portfólio <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($related as $item)
                    <div class="col-lg-4 col-md-6"><x-project-card :project="$item" /></div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('site.partials.cta')
@endsection
