@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Serviços'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Serviços' => null]" />

<section class="section-y">
    <div class="container">
        @if ($page && $page->body)
            <div class="row mb-60"><div class="col-lg-9"><div class="prose">{!! $page->body !!}</div></div></div>
        @endif

        @if ($services->isEmpty())
            <div class="ed-empty"><i class="fas fa-tools" aria-hidden="true"></i><p class="mb-0">Os serviços serão publicados brevemente.</p></div>
        @else
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <x-service-card :service="$service" heading-level="h2" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@include('site.partials.cta')
@endsection
