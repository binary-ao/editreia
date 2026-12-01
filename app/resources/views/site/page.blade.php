@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page->title" :lead="$page->subtitle" :image="$page->image" :crumbs="[$page->title => null]" />

<section class="section-y">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @if ($page->excerpt)
                    <p class="ed-section-lead mb-4">{{ $page->excerpt }}</p>
                @endif
                <div class="prose">{!! $page->body !!}</div>
                <p class="mt-5 small text-muted-ed">Última actualização: {{ $page->updated_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
