@props(['status'])
@php($published = $status === \App\Enums\PublishStatus::Published || $status === true)
<span class="a-badge {{ $published ? 'a-badge--published' : 'a-badge--draft' }}">
    <i class="fas {{ $published ? 'fa-globe' : 'fa-pen' }}"></i>{{ $status instanceof \App\Enums\PublishStatus ? $status->label() : ($published ? 'Publicado' : 'Oculto') }}
</span>
