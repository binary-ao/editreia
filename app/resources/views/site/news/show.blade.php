@extends('site.layouts.app')

@section('content')
<x-page-header :title="$post->title" :lead="$post->excerpt" :image="$post->cover" :crumbs="['Notícias' => route('news.index'), $post->title => null]" />

<section class="section-y">
    <div class="container">
        <div class="row justify-content-center">
            <article class="col-lg-9">
                <div class="ed-news-meta">
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toIso8601String() }}"><i class="far fa-calendar" aria-hidden="true"></i>{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}</time>
                    @endif
                    <span><i class="far fa-clock" aria-hidden="true"></i>{{ $post->readingMinutes() }} min de leitura</span>
                </div>

                @if ($post->cover)
                    <figure class="ed-detail-cover">
                        <x-img :media="$post->cover" size="medium" :alt="$post->cover->altText($post->title)" :lazy="false" sizes="(min-width: 992px) 75vw, 100vw" />
                        @if ($post->cover->caption)<figcaption class="small text-muted-ed mt-2">{{ $post->cover->caption }}</figcaption>@endif
                    </figure>
                @endif

                <div class="prose">{!! $post->body !!}</div>

                <div class="ed-share">
                    <span>Partilhar:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.show', $post->slug)) }}" target="_blank" rel="noopener" aria-label="Partilhar no Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('news.show', $post->slug)) }}" target="_blank" rel="noopener" aria-label="Partilhar no LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://wa.me/?text={{ urlencode($post->title.' '.route('news.show', $post->slug)) }}" target="_blank" rel="noopener" aria-label="Partilhar no WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>

                <p class="mt-4"><a href="{{ route('news.index') }}" class="link-arrow"><i class="fas fa-arrow-left" aria-hidden="true"></i> Todas as notícias</a></p>
            </article>
        </div>
    </div>
</section>

@if ($related->isNotEmpty())
    <section class="section-y bg-surface" aria-labelledby="related-news">
        <div class="container">
            <div class="ed-head-row">
                <h2 id="related-news" class="ed-section-title">Outras notícias</h2>
                <a href="{{ route('news.index') }}" class="link-arrow">Ver todas <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($related as $item)
                    <div class="col-lg-4 col-md-6"><x-news-card :post="$item" /></div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection

@push('jsonld')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'NewsArticle',
    'headline' => $post->title,
    'description' => $seo->metaDescription(),
    'image' => $post->cover ? [$post->cover->url()] : null,
    'datePublished' => $post->published_at?->toIso8601String(),
    'dateModified' => $post->updated_at->toIso8601String(),
    'mainEntityOfPage' => route('news.show', $post->slug),
    'publisher' => ['@type' => 'Organization', 'name' => setting('company.name', 'EDITREIA'), 'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/img/logo-editreia.png')]],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
