@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Galeria'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Galeria' => null]" />

<section class="section-y">
    <div class="container">
        @if ($categories->isNotEmpty())
            <nav class="ed-chips mb-5" aria-label="Filtrar por categoria">
                <a href="{{ route('gallery') }}" class="ed-chip {{ $active ? '' : 'active' }}">Todas</a>
                @foreach ($categories as $category)
                    <a href="{{ route('gallery', ['categoria' => $category->slug]) }}" class="ed-chip {{ $active?->id === $category->id ? 'active' : '' }}">
                        {{ $category->name }} <small>({{ $category->gallery_images_count }})</small>
                    </a>
                @endforeach
            </nav>
        @endif

        @if ($images->isEmpty())
            <div class="ed-empty"><i class="far fa-images" aria-hidden="true"></i><p class="mb-0">Ainda não existem imagens publicadas nesta categoria.</p></div>
        @else
            <div class="ed-gallery js-gallery">
                @foreach ($images as $image)
                    @php($caption = $image->label())
                    <a href="{{ $image->media->url() }}" class="ed-gallery__item popup-image" title="{{ $caption }}">
                        <x-img :media="$image->media" size="thumb" :alt="$image->media->altText($caption)" sizes="(min-width: 1200px) 25vw, (min-width: 768px) 33vw, 50vw" />
                        @if ($image->media->is_placeholder)
                            <span class="ed-demo-badge">Ilustrativa</span>
                        @endif
                        <span class="ed-gallery__zoom" aria-hidden="true"><i class="fas fa-search-plus"></i></span>
                        <span class="ed-gallery__cap">{{ $caption }}@if ($image->project && $image->title) · {{ $image->project->title }}@endif</span>
                    </a>
                @endforeach
            </div>
            {{ $images->links() }}
        @endif
    </div>
</section>
@endsection
