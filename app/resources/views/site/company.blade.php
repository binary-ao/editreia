@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page->title" :lead="$page->subtitle" :image="$page->image" :crumbs="['A Empresa' => null]" />

{{-- Quem somos --}}
<section class="section-y" aria-labelledby="who-title">
    <div class="container">
        <div class="row gy-5 align-items-center">
            <div class="col-lg-7">
                <span class="ed-eyebrow">Quem somos</span>
                <h2 id="who-title" class="ed-section-title">{{ $page->excerpt ?: $page->title }}</h2>
                <div class="prose">{!! $page->body !!}</div>
            </div>
            <div class="col-lg-5">
                @if ($mission || $vision)
                    <div class="d-grid gap-3">
                        @if ($mission)
                            <div class="ed-cred">
                                <span class="ed-cred__icon" aria-hidden="true"><i class="fas fa-bullseye"></i></span>
                                <div><h3>{{ $mission->title }}</h3><p>{{ $mission->excerpt }}</p></div>
                            </div>
                        @endif
                        @if ($vision)
                            <div class="ed-cred">
                                <span class="ed-cred__icon" aria-hidden="true"><i class="fas fa-binoculars"></i></span>
                                <div><h3>{{ $vision->title }}</h3><p>{{ $vision->excerpt }}</p></div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Valores --}}
@if ($values->isNotEmpty())
    <section class="section-y bg-surface bg-grid" aria-labelledby="values-title">
        <div class="container">
            <div class="text-center mb-60">
                <span class="ed-eyebrow">Directrizes estratégicas</span>
                <h2 id="values-title" class="ed-section-title">Os nossos valores</h2>
            </div>
            <div class="ed-values">
                @foreach ($values as $value)
                    <div class="ed-value" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <i class="{{ $value->icon ?: 'fas fa-check-circle' }}" aria-hidden="true"></i>
                        <h3>{{ $value->title }}</h3>
                        @if ($value->body)<p>{{ $value->body }}</p>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- História (só quando publicada no CMS) --}}
@if ($history && $history->body)
    <section class="section-y" aria-labelledby="history-title">
        <div class="container">
            <div class="row gy-5 align-items-center">
                @if ($history->image)
                    <div class="col-lg-5"><div class="ed-detail-cover mb-0"><x-img :media="$history->image" size="medium" :alt="$history->image->altText($history->title)" /></div></div>
                @endif
                <div class="{{ $history->image ? 'col-lg-7' : 'col-lg-10' }}">
                    <span class="ed-eyebrow">Percurso</span>
                    <h2 id="history-title" class="ed-section-title">{{ $history->title }}</h2>
                    <div class="prose">{!! $history->body !!}</div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- Áreas de actuação --}}
@if ($areas->isNotEmpty())
    <section class="section-y {{ $history && $history->body ? 'bg-surface' : '' }}" aria-labelledby="areas-title">
        <div class="container">
            <span class="ed-eyebrow">Áreas de actuação</span>
            <h2 id="areas-title" class="ed-section-title mb-5">Onde actuamos</h2>
            <div class="ed-areas">
                @foreach ($areas as $area)
                    <div class="ed-area">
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

{{-- Capacidade técnica e credenciais --}}
@if (($capacity && $capacity->body) || $credentials->isNotEmpty())
    <section class="section-y bg-dark-petrol bg-grid on-dark" aria-labelledby="capacity-title">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-5">
                    <span class="ed-eyebrow">Capacidade técnica</span>
                    <h2 id="capacity-title" class="ed-section-title">{{ $capacity?->title ?? 'Credenciais' }}</h2>
                    @if ($capacity && $capacity->body)
                        <div class="prose on-dark">{!! $capacity->body !!}</div>
                    @endif
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach ($credentials as $credential)
                            <div class="col-md-6">
                                <div class="ed-cred">
                                    <span class="ed-cred__icon" aria-hidden="true"><i class="{{ $credential->icon ?: 'fas fa-certificate' }}"></i></span>
                                    <div>
                                        <h3>{{ $credential->title }}</h3>
                                        @if ($credential->subtitle)<span class="ed-cred__sub">{{ $credential->subtitle }}</span>@endif
                                        @if ($credential->body)<p>{{ $credential->body }}</p>@endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- Diferenciais --}}
@if ($differentials->isNotEmpty())
    <section class="section-y" aria-labelledby="diff-title">
        <div class="container">
            <div class="text-center mb-60">
                <span class="ed-eyebrow">Porquê a EDITREIA</span>
                <h2 id="diff-title" class="ed-section-title">Diferenciais competitivos</h2>
            </div>
            <div class="row g-4">
                @foreach ($differentials as $diff)
                    <div class="col-lg-3 col-md-6">
                        <div class="ed-value h-100">
                            <i class="{{ $diff->icon ?: 'fas fa-check' }}" aria-hidden="true"></i>
                            <h3>{{ $diff->title }}</h3>
                            @if ($diff->body)<p>{{ $diff->body }}</p>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('site.partials.cta')
@endsection
