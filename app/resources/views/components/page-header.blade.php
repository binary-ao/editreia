{{-- Cabeçalho das páginas internas com breadcrumb (e dados estruturados BreadcrumbList). --}}
@props(['title', 'lead' => null, 'image' => null, 'crumbs' => []])
<section class="ed-pagehead">
    @if ($image)
        <div class="ed-pagehead__media" aria-hidden="true"><x-img :media="$image" size="medium" alt="" :lazy="false" /></div>
    @endif
    <div class="ed-hero__grid" aria-hidden="true"></div>
    <div class="container ed-pagehead__inner">
        <nav aria-label="Navegação estrutural">
            <ol class="ed-breadcrumb mb-3">
                <li><a href="{{ route('home') }}">Início</a></li>
                @foreach ($crumbs as $label => $url)
                    <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
                @endforeach
            </ol>
        </nav>
        <h1>{{ $title }}</h1>
        @if ($lead)
            <p>{{ $lead }}</p>
        @endif
    </div>
</section>
@php
    $position = 1;
    $items = [['@type' => 'ListItem', 'position' => $position++, 'name' => 'Início', 'item' => route('home')]];
    foreach ($crumbs as $label => $url) {
        $items[] = ['@type' => 'ListItem', 'position' => $position++, 'name' => $label, 'item' => $url ?: url()->current()];
    }
@endphp
@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
