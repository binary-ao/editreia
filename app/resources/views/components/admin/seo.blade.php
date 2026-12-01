{{-- Campos SEO comuns (meta title, description, OG, robots, canonical) com pré-visualização. --}}
@props(['model', 'url' => null, 'titleSource' => 'title', 'descSource' => 'excerpt'])
<div class="a-card">
    <div class="a-card__head"><h2><i class="fas fa-search me-2 text-muted"></i>SEO</h2></div>
    <div class="a-card__body">
        <div class="a-seo-preview mb-3" data-seo-preview data-title-field="meta_title" data-desc-field="meta_description"
             data-fallback-title="{{ $titleSource }}" data-fallback-desc="{{ $descSource }}" data-suffix="{{ setting('seo.title_suffix', ' | EDITREIA') }}">
            <div class="a-seo-preview__url">{{ $url ?? url('/') }}</div>
            <div class="a-seo-preview__title"></div>
            <div class="a-seo-preview__desc"></div>
        </div>
        <x-admin.input name="meta_title" label="Meta title" :value="$model->meta_title" maxlength="70" counter help="Vazio = usa o título. Ideal: 50–60 caracteres." />
        <x-admin.textarea name="meta_description" label="Meta description" :value="$model->meta_description" rows="3" maxlength="170" counter help="Vazio = usa o resumo. Ideal: 120–160 caracteres." />
        <x-admin.media name="og_image_id" label="Imagem de partilha (Open Graph)" :media="$model->ogImage" help="Vazio = usa a imagem principal. Recomendado 1200×630 px." />
        <x-admin.switch name="robots_index" label="Permitir indexação nos motores de busca" :checked="$model->robots_index ?? true" />
        <x-admin.input name="canonical_url" label="URL canónico" type="url" :value="$model->canonical_url" help="Só preencher se este conteúdo existir noutro endereço principal." />
    </div>
</div>
