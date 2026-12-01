@extends('admin.layouts.app')

@php($editing = $block->exists)
@section('title', $editing ? 'Editar bloco' : 'Novo bloco')
@section('breadcrumbs')<li><a href="{{ route('admin.blocks.index', ['grupo' => $block->group->value]) }}">Blocos · {{ $block->group->label() }}</a></li><li>{{ $editing ? $block->title : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.blocks.update', $block) : route('admin.blocks.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <x-admin.select name="group" label="Grupo" :options="\App\Enums\BlockGroup::options()" :value="$block->group" required />
                <x-admin.input name="title" label="Título" :value="$block->title" required maxlength="200" />
                <x-admin.input name="subtitle" label="Subtítulo" :value="$block->subtitle" maxlength="255" help="Credenciais: ex. «Alvará IRCOP de 5.ª classe». Indicadores: sufixo do número (ex.: +, %)." />
                <x-admin.input name="value" label="Valor (só indicadores)" :value="$block->value" maxlength="40" help="Ex.: 25. Publique apenas números confirmados." />
                <x-admin.textarea name="body" label="Texto" :value="$block->body" rows="4" maxlength="2000" counter />
                <x-admin.input name="icon" label="Ícone" :value="$block->icon" placeholder="fas fa-medal" help="Classe Font Awesome 5." />
                <x-admin.textarea name="notes" label="Nota interna (não publicada)" :value="$block->notes" rows="2" maxlength="500" />
            </div>
        </div>
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicado" :checked="$block->is_published" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$block->sort_order" min="0" />
                    <x-admin.media name="media_id" label="Imagem (opcional)" :media="$block->media" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
