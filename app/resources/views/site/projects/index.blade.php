@extends('site.layouts.app')

@section('content')
<x-page-header :title="$page?->title ?? 'Projectos'" :lead="$page?->subtitle" :image="$page?->image" :crumbs="['Projectos' => null]" />

<section class="section-y">
    <div class="container">
        <div class="ed-filters">
            <nav class="ed-chips" aria-label="Filtrar por categoria">
                <a href="{{ route('projects.index', array_filter(['q' => $search])) }}" class="ed-chip {{ $active ? '' : 'active' }}" @if (! $active) aria-current="true" @endif>Todos</a>
                @foreach ($categories as $category)
                    <a href="{{ route('projects.index', array_filter(['categoria' => $category->slug, 'q' => $search])) }}"
                       class="ed-chip {{ $active?->id === $category->id ? 'active' : '' }}"
                       @if ($active?->id === $category->id) aria-current="true" @endif>
                        {{ $category->name }} <small>({{ $category->projects_count }})</small>
                    </a>
                @endforeach
            </nav>
            <form class="ed-search" role="search" method="get" action="{{ route('projects.index') }}">
                @if ($active)<input type="hidden" name="categoria" value="{{ $active->slug }}">@endif
                <label for="project-search" class="visually-hidden">Pesquisar projectos</label>
                <input id="project-search" type="search" name="q" value="{{ $search }}" placeholder="Pesquisar por nome ou local" maxlength="80">
                <button type="submit" aria-label="Pesquisar"><i class="fas fa-search" aria-hidden="true"></i></button>
            </form>
        </div>

        @if ($search !== '')
            <p class="mb-4">{{ $projects->total() }} resultado(s) para «{{ $search }}». <a href="{{ route('projects.index', array_filter(['categoria' => $active?->slug])) }}">Limpar pesquisa</a></p>
        @endif

        @if ($projects->isEmpty())
            <div class="ed-empty">
                <i class="fas fa-drafting-compass" aria-hidden="true"></i>
                <p class="mb-0">Não foram encontrados projectos com estes critérios.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($projects as $project)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <x-project-card :project="$project" heading-level="h2" />
                    </div>
                @endforeach
            </div>
            {{ $projects->links() }}
        @endif
    </div>
</section>

@include('site.partials.cta')
@endsection
