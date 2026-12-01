@extends('site.layouts.app', ['seo' => new \App\Support\Seo('Página não encontrada', null, null, null, false)])

@section('content')
<section class="ed-pagehead" style="padding:140px 0 120px">
    <div class="ed-hero__grid" aria-hidden="true"></div>
    <div class="container ed-pagehead__inner text-center">
        <span class="ed-eyebrow ed-hero__eyebrow justify-content-center">Erro 404</span>
        <h1>Página não encontrada</h1>
        <p class="mx-auto">O endereço pode ter mudado ou o conteúdo já não está publicado.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-two">Ir para o início</a>
            <a href="{{ route('projects.index') }}" class="btn btn-ed-outline-light">Ver projectos</a>
        </div>
    </div>
</section>
@endsection
