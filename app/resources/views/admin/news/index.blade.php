@extends('admin.layouts.app')

@section('title', 'Notícias')
@section('breadcrumbs')<li>Notícias</li>@endsection
@section('actions')
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Nova notícia</a>
@endsection

@section('content')
<nav class="a-tabs" aria-label="Filtrar por estado">
    @foreach (['' => 'Todas', 'published' => 'Publicadas', 'draft' => 'Rascunhos', 'lixo' => 'Lixo ('.$trashCount.')'] as $key => $label)
        <a href="{{ route('admin.news.index', array_filter(['estado' => $key])) }}" class="{{ (string) $status === (string) $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</nav>

<form class="a-toolbar" method="get" action="{{ route('admin.news.index') }}" role="search" data-no-lock>
    @if ($status)<input type="hidden" name="estado" value="{{ $status }}">@endif
    <input type="search" name="q" value="{{ $term }}" class="form-control" style="max-width:300px" placeholder="Pesquisar por título" aria-label="Pesquisar">
    <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search me-1"></i>Pesquisar</button>
    @if ($term !== '')<a href="{{ route('admin.news.index', array_filter(['estado' => $status])) }}" class="btn btn-link">Limpar</a>@endif
</form>

<div class="a-card">
    @if ($news->isEmpty())
        <div class="a-empty"><i class="far fa-newspaper"></i>Nenhuma notícia encontrada.
            @if ($status !== 'lixo')<div class="mt-3"><a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">Escrever a primeira notícia</a></div>@endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table a-table a-table-responsive-stack">
                <thead><tr><th style="width:80px"></th><th>Notícia</th><th>Data</th><th>Estado</th><th class="text-end">Acções</th></tr></thead>
                <tbody>
                @foreach ($news as $post)
                    <tr>
                        <td>@if ($post->cover)<img src="{{ $post->cover->url('thumb') }}" alt="" class="a-thumb">@else<span class="a-thumb d-inline-block"></span>@endif</td>
                        <td data-label="Notícia">
                            @if ($post->trashed())
                                <span class="a-title">{{ $post->title }}</span>
                            @else
                                <a href="{{ route('admin.news.edit', $post) }}" class="a-title">{{ $post->title }}</a>
                            @endif
                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 90) }}</div>
                        </td>
                        <td data-label="Data" class="small text-muted text-nowrap">
                            {{ $post->published_at?->format('d/m/Y H:i') ?? '—' }}
                            @if ($post->published_at && $post->published_at->isFuture())<br><span class="a-badge a-badge--info">Agendada</span>@endif
                        </td>
                        <td data-label="Estado">
                            <x-admin.status :status="$post->status" />
                            @if ($post->is_featured)<span class="a-badge a-badge--featured"><i class="fas fa-star"></i>Homepage</span>@endif
                        </td>
                        <td>
                            <div class="a-actions">
                                @if ($post->trashed())
                                    <form method="post" action="{{ route('admin.news.restore', $post->id) }}">@csrf
                                        <button class="btn btn-sm btn-outline-primary" type="submit"><i class="fas fa-undo me-1"></i>Restaurar</button>
                                    </form>
                                @else
                                    @if ($post->isPublished())
                                        <a href="{{ route('news.show', $post->slug) }}" class="btn btn-sm btn-light" target="_blank" title="Ver no site" aria-label="Ver no site"><i class="fas fa-external-link-alt"></i></a>
                                    @endif
                                    <form method="post" action="{{ route('admin.news.toggle', $post) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $post->is_featured ? 'unfeature' : 'feature' }}">
                                        <button class="btn btn-sm btn-light" type="submit" title="{{ $post->is_featured ? 'Retirar da homepage' : 'Destacar na homepage' }}" aria-label="Destacar"><i class="{{ $post->is_featured ? 'fas' : 'far' }} fa-star text-warning"></i></button>
                                    </form>
                                    <form method="post" action="{{ route('admin.news.toggle', $post) }}">@csrf @method('PATCH')
                                        <input type="hidden" name="action" value="{{ $post->status === \App\Enums\PublishStatus::Published ? 'unpublish' : 'publish' }}">
                                        <button class="btn btn-sm btn-light" type="submit">{{ $post->status === \App\Enums\PublishStatus::Published ? 'Despublicar' : 'Publicar' }}</button>
                                    </form>
                                    <a href="{{ route('admin.news.edit', $post) }}" class="btn btn-sm btn-outline-primary" aria-label="Editar"><i class="fas fa-pen"></i></a>
                                    <x-admin.delete :action="route('admin.news.destroy', $post)" confirm="Enviar a notícia «{{ $post->title }}» para o lixo? Poderá restaurá-la depois." />
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $news->links() }}</div>
@endsection
