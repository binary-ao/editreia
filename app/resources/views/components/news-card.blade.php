@props(['post', 'headingLevel' => 'h3'])
<article class="ed-news-card">
    <div class="ed-news-card__media">
        @if ($post->cover)
            <x-img :media="$post->cover" size="medium" :alt="$post->cover->altText($post->title)" sizes="(min-width: 1200px) 33vw, (min-width: 768px) 50vw, 100vw" />
        @else
            <span class="ed-news-card__placeholder" aria-hidden="true"><img src="{{ asset('assets/img/simbolo-editreia.png') }}" alt=""></span>
        @endif
    </div>
    <div class="ed-news-card__body">
        @if ($post->published_at)
            <time class="ed-news-card__date" datetime="{{ $post->published_at->toDateString() }}">
                <i class="far fa-calendar" aria-hidden="true"></i>{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}
            </time>
        @endif
        <{{ $headingLevel }}><a href="{{ route('news.show', $post->slug) }}" class="stretched-link">{{ $post->title }}</a></{{ $headingLevel }}>
        @if ($post->excerpt)
            <p>{{ \Illuminate\Support\Str::limit($post->excerpt, 160) }}</p>
        @endif
        <span class="link-arrow" aria-hidden="true">Ler notícia <i class="fas fa-arrow-right"></i></span>
    </div>
</article>
