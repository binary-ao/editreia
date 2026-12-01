@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Clientes e Parceiros'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Clientes e Parceiros' => null]" />

<section class="section-y" aria-labelledby="clients-title">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <span class="ed-eyebrow">Clientes</span>
                <h2 id="clients-title" class="ed-section-title">Instituições que confiam em nós</h2>
                @if ($page && $page->body)
                    <div class="prose">{!! $page->body !!}</div>
                @endif
            </div>
        </div>
        @if ($clients->isEmpty())
            <div class="ed-empty"><i class="fas fa-landmark" aria-hidden="true"></i><p class="mb-0">A lista de clientes será publicada brevemente.</p></div>
        @else
            <ul class="ed-org-list">
                @foreach ($clients as $client)
                    <li class="ed-org" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                        @if ($client->logo)
                            <x-img :media="$client->logo" size="thumb" :alt="$client->name" style="width:56px;height:56px;object-fit:contain" />
                        @else
                            <span class="ed-monogram" aria-hidden="true">{{ $client->monogram() }}</span>
                        @endif
                        <div>
                            <h3>@if ($client->website)<a href="{{ $client->website }}" target="_blank" rel="noopener">{{ $client->name }}</a>@else{{ $client->name }}@endif</h3>
                            @if ($client->region)<p>{{ $client->region }}</p>@endif
                            @if ($client->description)<p>{{ $client->description }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

@if ($partners->isNotEmpty())
    <section class="section-y bg-surface bg-grid" aria-labelledby="partners-title">
        <div class="container">
            <span class="ed-eyebrow">Parceiros</span>
            <h2 id="partners-title" class="ed-section-title mb-5">Trabalhamos em rede</h2>
            <div class="row g-4">
                @foreach ($partners as $partner)
                    <div class="col-lg-4 col-md-6">
                        <div class="ed-logo-card h-100 align-items-start text-start">
                            @if ($partner->logo)
                                <x-img :media="$partner->logo" size="thumb" :alt="'Logótipo '.$partner->name" />
                            @else
                                <span class="ed-monogram" aria-hidden="true">{{ $partner->monogram() }}</span>
                            @endif
                            <h3 class="h5 mb-0">{{ $partner->name }}</h3>
                            @if ($partner->description)<p class="mb-0">{{ $partner->description }}</p>@endif
                            @if ($partner->website)
                                <a href="{{ $partner->website }}" target="_blank" rel="noopener" class="link-arrow">Visitar website <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('site.partials.cta')
@endsection
