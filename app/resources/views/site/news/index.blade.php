@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Notícias'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Notícias' => null]" />

<section class="section-y">
    <div class="container">
        @if ($news->isEmpty())
            <div class="ed-empty">
                <i class="far fa-newspaper" aria-hidden="true"></i>
                <p class="mb-3">Ainda não existem notícias publicadas.</p>
                <a href="{{ route('projects.index') }}" class="link-arrow">Conheça os nossos projectos <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        @else
            <div class="row g-4">
                @foreach ($news as $post)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <x-news-card :post="$post" heading-level="h2" />
                    </div>
                @endforeach
            </div>
            {{ $news->links() }}
        @endif
    </div>
</section>

@include('site.partials.cta')
@endsection
